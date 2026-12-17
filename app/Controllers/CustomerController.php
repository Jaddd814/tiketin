<?php

namespace App\Controllers;

use App\Models\BookingModel;

class CustomerController extends AppController
{
    public function dashboard()
    {
        (new BookingModel())->releaseExpired();

        $uid = (int) session('user_id');
        $db  = db_connect();

        $stat = $db->query(
            "SELECT COUNT(*) AS total,
                    SUM(status='pending') AS pending,
                    COALESCE(SUM(CASE WHEN status='paid' THEN quantity END),0) AS tiket,
                    COALESCE(SUM(CASE WHEN status='paid' THEN total_amount END),0) AS belanja
             FROM bookings WHERE user_id = ?",
            [$uid]
        )->getRowArray();

        $terbaru = $db->table('bookings b')
            ->select('b.*, e.event_name, e.event_date')
            ->join('events e', 'e.id = b.event_id')
            ->where('b.user_id', $uid)
            ->orderBy('b.id', 'DESC')->limit(5)->get()->getResultArray();

        return view('customer/dashboard', ['title' => 'Dashboard - TIKETIN', 'stat' => $stat, 'terbaru' => $terbaru]);
    }
}
