<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_code', 'user_id', 'event_id', 'quantity', 'unit_price', 'total_amount',
        'status', 'payment_method', 'ticket_code', 'paid_at',
    ];

    /**
     * Booking pending yang melewati batas bayar -> Expired, stok dikembalikan.
     * Dipanggil saat halaman dibuka (tanpa perlu cron).
     */
    public function releaseExpired(): void
    {
        $menit = config('Tiketin')->paymentTimeout;
        $batas = date('Y-m-d H:i:s', strtotime("-{$menit} minutes"));
        $list  = $this->where('status', 'pending')->where('created_at <', $batas)->findAll();

        foreach ($list as $b) {
            $this->db->transStart();
            $this->db->query("UPDATE bookings SET status='expired', updated_at=? WHERE id=? AND status='pending'", [date('Y-m-d H:i:s'), $b['id']]);
            if ($this->db->affectedRows() > 0) {
                $this->db->query('UPDATE events SET sold = GREATEST(sold - ?, 0) WHERE id = ?', [$b['quantity'], $b['event_id']]);
            }
            $this->db->transComplete();
        }
    }

    public function newCode(): string
    {
        do {
            $kode = 'TKT-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        } while ($this->where('booking_code', $kode)->countAllResults() > 0);

        return $kode;
    }
}
