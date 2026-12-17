<?php

namespace App\Controllers;

use App\Models\BookingModel;

class BookingController extends AppController
{
    /** Riwayat pesanan milik customer yang login */
    public function index()
    {
        $bm = new BookingModel();
        $bm->releaseExpired();

        $status = (string) $this->request->getGet('status');

        $q = $bm->select('bookings.*, events.event_name, events.event_date')
            ->join('events', 'events.id = bookings.event_id')
            ->where('bookings.user_id', session('user_id'));

        if (in_array($status, ['pending', 'paid', 'expired', 'cancelled'], true)) {
            $q->where('bookings.status', $status);
        }

        return view('customer/bookings', [
            'title'    => 'Pesanan Saya - TIKETIN',
            'bookings' => $q->orderBy('bookings.id', 'DESC')->paginate(10),
            'pager'    => $bm->pager,
            'status'   => $status,
        ]);
    }

    /** Buat booking + kurangi stok (atomik dengan database transaction + row lock) */
    public function store()
    {
        $ok = $this->cek([
            'event_id' => 'required|is_natural_no_zero',
            'quantity' => 'required|is_natural_no_zero',
        ], ['event_id' => 'Acara', 'quantity' => 'Jumlah tiket']);

        if (! $ok) {
            return $this->kembaliDenganError();
        }

        $eventId = (int) $this->request->getPost('event_id');
        $qty     = (int) $this->request->getPost('quantity');
        $cfg     = config('Tiketin');
        $db      = db_connect();
        $bm      = new BookingModel();
        $bm->releaseExpired();

        $db->transBegin();

        // Kunci baris acara supaya dua pembeli tidak mengambil stok yang sama
        $ev = $db->query(
            "SELECT * FROM events WHERE id = ? AND status = 'published' AND deleted_at IS NULL FOR UPDATE",
            [$eventId]
        )->getRowArray();

        $error = null;
        if (! $ev) {
            $error = 'Acara tidak ditemukan.';
        } elseif ($ev['event_date'] < date('Y-m-d')) {
            $error = 'Acara ini sudah berlalu.';
        } elseif ($qty > (int) $ev['max_per_order']) {
            $error = 'Maksimal pembelian ' . $ev['max_per_order'] . ' tiket per transaksi.';
        } elseif ($qty > ((int) $ev['quota'] - (int) $ev['sold'])) {
            $error = 'Stok tiket tidak mencukupi. Sisa ' . max(0, (int) $ev['quota'] - (int) $ev['sold']) . ' tiket.';
        }

        if ($error) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', $error);
        }

        $subtotal = $qty * (int) $ev['price'];
        $biaya    = $subtotal > 0 ? $cfg->adminFee : 0;
        $kode     = $bm->newCode();

        $bm->insert([
            'booking_code' => $kode,
            'user_id'      => session('user_id'),
            'event_id'     => $eventId,
            'quantity'     => $qty,
            'unit_price'   => $ev['price'],
            'total_amount' => $subtotal + $biaya,
            'status'       => 'pending',
        ]);
        $db->query('UPDATE events SET sold = sold + ? WHERE id = ?', [$qty, $eventId]);

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', 'Gagal membuat pesanan. Coba lagi.');
        }
        $db->transCommit();

        return redirect()->to(base_url('customer/bookings/' . $kode))
            ->with('success', 'Pesanan dibuat. Selesaikan pembayaran dalam ' . $cfg->paymentTimeout . ' menit.');
    }

    public function show(string $kode)
    {
        $bm = new BookingModel();
        $bm->releaseExpired();

        $booking = $this->milik($kode);

        $event = db_connect()->table('events e')
            ->select('e.*, c.category_name')
            ->join('event_categories c', 'c.id = e.category_id')
            ->where('e.id', $booking['event_id'])->get()->getRowArray();

        $cfg = config('Tiketin');

        return view('customer/booking_detail', [
            'title'    => 'Pesanan ' . $kode . ' - TIKETIN',
            'booking'  => $booking,
            'event'    => $event,
            'metode'   => $cfg->paymentMethods,
            'biaya'    => (int) $booking['total_amount'] - ((int) $booking['quantity'] * (int) $booking['unit_price']),
            'batas'    => strtotime($booking['created_at']) + $cfg->paymentTimeout * 60,
        ]);
    }

    /** Pembayaran (simulasi). Pada produksi, bagian ini dipanggil dari callback payment gateway. */
    public function pay(string $kode)
    {
        $booking = $this->milik($kode);
        $metode  = (string) $this->request->getPost('payment_method');

        if (! in_array($metode, config('Tiketin')->paymentMethods, true)) {
            return redirect()->back()->with('error', 'Pilih metode pembayaran yang valid.');
        }

        $db = db_connect();
        $db->transBegin();

        $b = $db->query('SELECT * FROM bookings WHERE id = ? FOR UPDATE', [$booking['id']])->getRowArray();

        if ($b['status'] !== 'pending') {
            $db->transRollback();

            return redirect()->back()->with('error', 'Pesanan ini sudah tidak dapat dibayar (status: ' . $b['status'] . ').');
        }

        do {
            $tiket = 'TK-' . strtoupper(bin2hex(random_bytes(4)));
        } while ($db->table('bookings')->where('ticket_code', $tiket)->countAllResults() > 0);

        $db->query(
            "UPDATE bookings SET status='paid', payment_method=?, ticket_code=?, paid_at=?, updated_at=? WHERE id=? AND status='pending'",
            [$metode, $tiket, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'), $b['id']]
        );
        $db->transCommit();

        return redirect()->to(base_url('customer/bookings/' . $kode))->with('success', 'Pembayaran berhasil! E-ticket Anda sudah terbit.');
    }

    public function cancel(string $kode)
    {
        $booking = $this->milik($kode);
        $db      = db_connect();

        $db->transBegin();
        $db->query("UPDATE bookings SET status='cancelled', updated_at=? WHERE id=? AND status='pending'", [date('Y-m-d H:i:s'), $booking['id']]);

        if ($db->affectedRows() > 0) {
            $db->query('UPDATE events SET sold = GREATEST(sold - ?, 0) WHERE id = ?', [$booking['quantity'], $booking['event_id']]);
            $db->transCommit();

            return redirect()->to(base_url('customer/bookings'))->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
        }

        $db->transRollback();

        return redirect()->back()->with('error', 'Hanya pesanan yang menunggu pembayaran yang bisa dibatalkan.');
    }

    /** Ambil booking milik user yang login (otorisasi berbasis kepemilikan data) */
    private function milik(string $kode): array
    {
        $b = (new BookingModel())->where('booking_code', $kode)->where('user_id', session('user_id'))->first();

        if (! $b) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        return $b;
    }
}
