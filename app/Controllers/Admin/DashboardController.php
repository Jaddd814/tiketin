<?php

namespace App\Controllers\Admin;

use App\Controllers\AppController;
use App\Models\BookingModel;

class DashboardController extends AppController
{
    public function index()
    {
        (new BookingModel())->releaseExpired();
        $db = db_connect();

        $ringkas = $db->query(
            "SELECT COUNT(*) AS transaksi,
                    COALESCE(SUM(quantity),0) AS tiket,
                    COALESCE(SUM(total_amount),0) AS pendapatan
             FROM bookings WHERE status = 'paid'"
        )->getRowArray();

        $stat = [
            'events'     => $db->table('events')->where('deleted_at', null)->countAllResults(),
            'tiket'      => (int) $ringkas['tiket'],
            'transaksi'  => (int) $ringkas['transaksi'],
            'pendapatan' => (int) $ringkas['pendapatan'],
            'pelanggan'  => $db->table('users')->where('role', 'customer')->countAllResults(),
            'pending'    => $db->table('bookings')->where('status', 'pending')->countAllResults(),
        ];

        // Grafik penjualan 7 hari terakhir
        $dari  = date('Y-m-d', strtotime('-6 days'));
        $baris = $db->query(
            "SELECT DATE(paid_at) AS tgl, SUM(total_amount) AS rev, SUM(quantity) AS qty
             FROM bookings WHERE status='paid' AND paid_at >= ? GROUP BY DATE(paid_at)",
            [$dari . ' 00:00:00']
        )->getResultArray();
        $map = array_column($baris, null, 'tgl');

        $label = $pendapatan = $jumlah = [];
        for ($i = 6; $i >= 0; $i--) {
            $d            = date('Y-m-d', strtotime("-{$i} days"));
            $label[]      = date('d/m', strtotime($d));
            $pendapatan[] = (int) ($map[$d]['rev'] ?? 0);
            $jumlah[]     = (int) ($map[$d]['qty'] ?? 0);
        }

        $terbaru = $db->table('bookings b')
            ->select('b.booking_code, b.total_amount, b.status, b.created_at, u.name AS pelanggan, e.event_name')
            ->join('users u', 'u.id = b.user_id')->join('events e', 'e.id = b.event_id')
            ->orderBy('b.id', 'DESC')->limit(6)->get()->getResultArray();

        $populer = $db->table('events')->select('event_name, sold, quota')
            ->where('deleted_at', null)->orderBy('sold', 'DESC')->limit(5)->get()->getResultArray();

        return view('admin/dashboard', [
            'title' => 'Dashboard Admin - TIKETIN', 'stat' => $stat, 'terbaru' => $terbaru, 'populer' => $populer,
            'chart' => ['label' => $label, 'pendapatan' => $pendapatan, 'jumlah' => $jumlah],
        ]);
    }
}
