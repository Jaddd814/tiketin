<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'TIKETIN - Pemesanan Tiket Online',

            'categories' => [
                ['name' => 'Seminar & Workshop', 'icon' => 'bi-mortarboard'],
                ['name' => 'Konser & Pertunjukan', 'icon' => 'bi-music-note-beamed'],
                ['name' => 'Pendidikan', 'icon' => 'bi-book'],
                ['name' => 'Festival & Pameran', 'icon' => 'bi-balloon'],
                ['name' => 'Komunitas', 'icon' => 'bi-people'],
            ],

            // Data dummy, nanti diganti dari EventModel
            'popularEvents' => [
                [
                    'name'     => 'Tech Summit Surabaya 2027',
                    'slug'     => 'tech-summit-surabaya-2027',
                    'category' => 'Seminar & Workshop',
                    'date'     => '15 Jan 2027',
                    'venue'    => 'Grand City Convention Hall, Surabaya',
                    'price'    => 150000,
                    'icon'     => 'bi-cpu',
                    'tone'     => 'tone-1',
                    'left'     => 42,
                ],
                [
                    'name'     => 'Malam Musik Nusantara',
                    'slug'     => 'malam-musik-nusantara',
                    'category' => 'Konser & Pertunjukan',
                    'date'     => '30 Jan 2027',
                    'venue'    => 'Dyandra Convention Center',
                    'price'    => 250000,
                    'icon'     => 'bi-music-note-beamed',
                    'tone'     => 'tone-2',
                    'left'     => 120,
                ],
                [
                    'name'     => 'Festival Kuliner & Budaya',
                    'slug'     => 'festival-kuliner-budaya',
                    'category' => 'Festival & Pameran',
                    'date'     => '6 Feb 2027',
                    'venue'    => 'Taman Bungkul, Surabaya',
                    'price'    => 35000,
                    'icon'     => 'bi-balloon-heart',
                    'tone'     => 'tone-3',
                    'left'     => 300,
                ],
            ],

            'latestEvents' => [
                [
                    'name'     => 'Workshop UI/UX untuk Pemula',
                    'slug'     => 'workshop-ui-ux-pemula',
                    'category' => 'Seminar & Workshop',
                    'date'     => '20 Feb 2027',
                    'venue'    => 'Co-Working Space Gubeng',
                    'price'    => 100000,
                    'icon'     => 'bi-palette',
                    'tone'     => 'tone-4',
                    'left'     => 25,
                ],
                [
                    'name'     => 'Seminar Beasiswa Luar Negeri',
                    'slug'     => 'seminar-beasiswa-luar-negeri',
                    'category' => 'Pendidikan',
                    'date'     => '27 Feb 2027',
                    'venue'    => 'Aula Universitas, Surabaya',
                    'price'    => 0,
                    'icon'     => 'bi-globe-asia-australia',
                    'tone'     => 'tone-1',
                    'left'     => 180,
                ],
                [
                    'name'     => 'Komunitas Fotografi Meetup',
                    'slug'     => 'komunitas-fotografi-meetup',
                    'category' => 'Komunitas',
                    'date'     => '8 Mar 2027',
                    'venue'    => 'Kota Lama, Surabaya',
                    'price'    => 50000,
                    'icon'     => 'bi-camera',
                    'tone'     => 'tone-2',
                    'left'     => 60,
                ],
            ],
        ];

        return view('home/index', $data);
    }
}