<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\EventCategoryModel;
use App\Models\EventModel;

class HomeController extends AppController
{
    public function index()
    {
        (new BookingModel())->releaseExpired();

        $events = new EventModel();
        $db     = db_connect();

        $data = [
            'title'         => 'TIKETIN - Pemesanan Tiket Online',
            'categories'    => (new EventCategoryModel())->orderBy('category_name')->findAll(),
            'popularEvents' => $events->catalog()->orderBy('events.sold', 'DESC')->limit(3)->find(),
            'latestEvents'  => $events->catalog()->orderBy('events.created_at', 'DESC')->limit(3)->find(),
            'stat'          => [
                'events'  => $events->where('status', 'published')->countAllResults(),
                'tickets' => (int) ($db->query("SELECT COALESCE(SUM(quantity),0) AS n FROM bookings WHERE status='paid'")->getRow()->n ?? 0),
                'users'   => $db->table('users')->countAllResults(),
            ],
        ];

        return view('home/index', $data);
    }
}
