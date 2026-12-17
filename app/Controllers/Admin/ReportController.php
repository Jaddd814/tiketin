<?php

namespace App\Controllers\Admin;

use App\Controllers\AppController;
use App\Models\EventModel;

/** Laporan penjualan tiket + ekspor PDF (Dompdf) */
class ReportController extends AppController
{
    public function index()
    {
        [$rows, $total, $filter] = $this->ambilData();

        return view('admin/reports/index', [
            'title'  => 'Laporan Penjualan - TIKETIN',
            'rows'   => $rows,
            'total'  => $total,
            'filter' => $filter,
            'events' => (new EventModel())->orderBy('event_name')->findAll(),
            'pdfAda' => class_exists(\Dompdf\Dompdf::class),
        ]);
    }

    public function pdf()
    {
        if (! class_exists(\Dompdf\Dompdf::class)) {
            return redirect()->to(base_url('admin/reports'))
                ->with('error', 'Library Dompdf belum terpasang. Jalankan: composer require dompdf/dompdf');
        }

        [$rows, $total, $filter] = $this->ambilData();

        $namaAcara = 'Semua acara';
        if ($filter['event_id']) {
            $ev = (new EventModel())->withDeleted()->find($filter['event_id']);
            $namaAcara = $ev['event_name'] ?? $namaAcara;
        }

        $html = view('admin/reports/pdf', [
            'rows' => $rows, 'total' => $total, 'filter' => $filter, 'namaAcara' => $namaAcara,
            'dicetakOleh' => session('name'),
        ]);

        $opsi = new \Dompdf\Options();
        $opsi->set('defaultFont', 'DejaVu Sans');
        $pdf = new \Dompdf\Dompdf($opsi);
        $pdf->loadHtml($html);
        $pdf->setPaper('A4', 'landscape');
        $pdf->render();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="laporan-penjualan-' . date('Ymd-His') . '.pdf"')
            ->setBody($pdf->output());
    }

    /** @return array{0: array, 1: array, 2: array} */
    private function ambilData(): array
    {
        $filter = [
            'from'     => (string) $this->request->getGet('from'),
            'to'       => (string) $this->request->getGet('to'),
            'event_id' => (int) $this->request->getGet('event_id'),
        ];

        $b = db_connect()->table('bookings b')
            ->select('b.booking_code, b.quantity, b.unit_price, b.total_amount, b.payment_method, b.paid_at, u.name AS pelanggan, e.event_name')
            ->join('users u', 'u.id = b.user_id')
            ->join('events e', 'e.id = b.event_id')
            ->where('b.status', 'paid');

        if ($filter['from'] !== '' && strtotime($filter['from'])) {
            $b->where('b.paid_at >=', date('Y-m-d', strtotime($filter['from'])) . ' 00:00:00');
        }
        if ($filter['to'] !== '' && strtotime($filter['to'])) {
            $b->where('b.paid_at <=', date('Y-m-d', strtotime($filter['to'])) . ' 23:59:59');
        }
        if ($filter['event_id'] > 0) {
            $b->where('b.event_id', $filter['event_id']);
        }

        $rows  = $b->orderBy('b.paid_at', 'DESC')->get()->getResultArray();
        $total = [
            'transaksi' => count($rows),
            'tiket'     => array_sum(array_column($rows, 'quantity')),
            'pendapatan' => array_sum(array_column($rows, 'total_amount')),
        ];

        return [$rows, $total, $filter];
    }
}
