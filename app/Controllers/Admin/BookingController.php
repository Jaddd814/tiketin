<?php

namespace App\Controllers\Admin;

use App\Controllers\AppController;
use App\Models\BookingModel;

/** Daftar seluruh transaksi (read-only) dengan pencarian & filter */
class BookingController extends AppController
{
    public function index()
    {
        $bm = new BookingModel();
        $bm->releaseExpired();

        $q      = trim((string) $this->request->getGet('q'));
        $status = (string) $this->request->getGet('status');

        $query = $bm->select('bookings.*, users.name AS pelanggan, users.email, events.event_name')
            ->join('users', 'users.id = bookings.user_id')
            ->join('events', 'events.id = bookings.event_id');

        if ($q !== '') {
            $query->groupStart()
                ->like('bookings.booking_code', $q)
                ->orLike('users.name', $q)
                ->orLike('events.event_name', $q)
                ->groupEnd();
        }
        if (in_array($status, ['pending', 'paid', 'expired', 'cancelled'], true)) {
            $query->where('bookings.status', $status);
        }

        return view('admin/bookings/index', [
            'title'    => 'Transaksi - TIKETIN',
            'bookings' => $query->orderBy('bookings.id', 'DESC')->paginate(10),
            'pager'    => $bm->pager,
            'q'        => $q,
            'status'   => $status,
        ]);
    }
}
