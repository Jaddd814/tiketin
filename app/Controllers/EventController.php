<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\EventCategoryModel;
use App\Models\EventModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class EventController extends AppController
{
    /** Daftar acara + pencarian & filter */
    public function index()
    {
        (new BookingModel())->releaseExpired();

        $q        = trim((string) $this->request->getGet('q'));
        $kategori = (int) $this->request->getGet('category');
        $urut     = (string) $this->request->getGet('sort');

        $model = new EventModel();
        $query = $model->catalog();

        if ($q !== '') {
            $query->groupStart()->like('events.event_name', $q)->orLike('events.venue', $q)->groupEnd();
        }
        if ($kategori > 0) {
            $query->where('events.category_id', $kategori);
        }

        match ($urut) {
            'murah'  => $query->orderBy('events.price', 'ASC'),
            'terbaru' => $query->orderBy('events.created_at', 'DESC'),
            default  => $query->orderBy('events.event_date', 'ASC'),
        };

        return view('events/index', [
            'title'      => 'Daftar Acara - TIKETIN',
            'events'     => $query->paginate(9),
            'pager'      => $model->pager,
            'categories' => (new EventCategoryModel())->orderBy('category_name')->findAll(),
            'q'          => $q,
            'kategori'   => $kategori,
            'urut'       => $urut,
        ]);
    }

    public function show(string $slug)
    {
        (new BookingModel())->releaseExpired();

        $event = (new EventModel())->withCategory()
            ->where('events.slug', $slug)
            ->where('events.status', 'published')
            ->first();

        if (! $event) {
            throw PageNotFoundException::forPageNotFound('Acara tidak ditemukan.');
        }

        return view('events/show', ['title' => $event['event_name'] . ' - TIKETIN', 'event' => $event]);
    }
}
