<?php

namespace App\Controllers\Admin;

use App\Controllers\AppController;
use App\Models\EventCategoryModel;
use App\Models\EventModel;

/** CRUD Acara (modul 1) */
class EventController extends AppController
{
    private const RULES = [
        'event_name'    => 'required|min_length[3]|max_length[150]',
        'category_id'   => 'required|is_not_unique[event_categories.id]',
        'description'   => 'permit_empty|max_length[5000]',
        'event_date'    => 'required|valid_date[Y-m-d]',
        'start_time'    => 'required|valid_date[H:i]',
        'venue'         => 'required|min_length[3]|max_length[150]',
        'price'         => 'required|is_natural',
        'quota'         => 'required|is_natural_no_zero',
        'max_per_order' => 'required|is_natural_no_zero|less_than_equal_to[20]',
        'status'        => 'required|in_list[draft,published]',
    ];

    private const LABEL = [
        'event_name' => 'Nama acara', 'category_id' => 'Kategori', 'description' => 'Deskripsi',
        'event_date' => 'Tanggal', 'start_time' => 'Jam mulai', 'venue' => 'Lokasi', 'price' => 'Harga',
        'quota' => 'Kuota', 'max_per_order' => 'Maks. beli per transaksi', 'status' => 'Status', 'poster' => 'Poster',
    ];

    /** Aturan validasi. Poster hanya divalidasi jika ada file yang diunggah (permit_empty melewati validasi file). */
    private function aturan(): array
    {
        $rules = self::RULES;
        $file  = $this->request->getFile('poster');

        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['poster'] = 'uploaded[poster]|is_image[poster]|mime_in[poster,image/jpg,image/jpeg,image/png,image/webp]|ext_in[poster,png,jpg,jpeg,webp]|max_size[poster,2048]';
        }

        return $rules;
    }

    public function index()
    {
        $q      = trim((string) $this->request->getGet('q'));
        $status = (string) $this->request->getGet('status');
        $model  = new EventModel();
        $query  = $model->withCategory();

        if ($q !== '') {
            $query->groupStart()->like('events.event_name', $q)->orLike('events.venue', $q)->groupEnd();
        }
        if (in_array($status, ['draft', 'published'], true)) {
            $query->where('events.status', $status);
        }

        return view('admin/events/index', [
            'title'  => 'Kelola Acara - TIKETIN',
            'events' => $query->orderBy('events.id', 'DESC')->paginate(10),
            'pager'  => $model->pager,
            'q'      => $q,
            'status' => $status,
        ]);
    }

    public function create()
    {
        return view('admin/events/form', [
            'title' => 'Tambah Acara - TIKETIN', 'event' => null,
            'categories' => (new EventCategoryModel())->orderBy('category_name')->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->cek($this->aturan(), self::LABEL)) {
            return $this->kembaliDenganError();
        }

        $model = new EventModel();
        $data  = $this->ambilData();
        $data['slug']   = $model->uniqueSlug($data['event_name']);
        $data['sold']   = 0;
        $data['poster'] = $this->simpanPoster();

        $model->insert($data);

        return redirect()->to(base_url('admin/events'))->with('success', 'Acara berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin/events/form', [
            'title' => 'Edit Acara - TIKETIN', 'event' => $this->cari($id),
            'categories' => (new EventCategoryModel())->orderBy('category_name')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $event = $this->cari($id);

        if (! $this->cek($this->aturan(), self::LABEL)) {
            return $this->kembaliDenganError();
        }

        $data = $this->ambilData();

        if ((int) $data['quota'] < (int) $event['sold']) {
            return redirect()->back()->withInput()->with('errors', ['quota' => 'Kuota tidak boleh kurang dari tiket yang sudah terjual/dipesan (' . $event['sold'] . ').']);
        }

        $model = new EventModel();
        if ($data['event_name'] !== $event['event_name']) {
            $data['slug'] = $model->uniqueSlug($data['event_name'], $id);
        }

        $poster = $this->simpanPoster();
        if ($poster) {
            $this->hapusFile($event['poster']);
            $data['poster'] = $poster;
        }

        $model->update($id, $data);

        return redirect()->to(base_url('admin/events'))->with('success', 'Acara berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $event = $this->cari($id);
        (new EventModel())->delete($id); // soft delete (diarsipkan)

        return redirect()->to(base_url('admin/events'))->with('success', 'Acara "' . $event['event_name'] . '" dihapus (diarsipkan).');
    }

    // ---------- helper ----------
    private function cari(int $id): array
    {
        $e = (new EventModel())->find($id);
        if (! $e) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Acara tidak ditemukan.');
        }

        return $e;
    }

    private function ambilData(): array
    {
        $p = $this->request;

        return [
            'event_name'    => trim($p->getPost('event_name')),
            'category_id'   => (int) $p->getPost('category_id'),
            'description'   => trim((string) $p->getPost('description')),
            'event_date'    => $p->getPost('event_date'),
            'start_time'    => $p->getPost('start_time'),
            'venue'         => trim($p->getPost('venue')),
            'price'         => (int) $p->getPost('price'),
            'quota'         => (int) $p->getPost('quota'),
            'max_per_order' => (int) $p->getPost('max_per_order'),
            'status'        => $p->getPost('status'),
        ];
    }

    /** Simpan poster dengan nama acak. Mengembalikan nama file atau null. */
    private function simpanPoster(): ?string
    {
        $file = $this->request->getFile('poster');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $ext = $file->guessExtension(); // berdasarkan isi file, bukan nama dari pengguna
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return null;
        }

        $dir = FCPATH . 'uploads/posters';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $nama = bin2hex(random_bytes(12)) . '.' . $ext;
        $file->move($dir, $nama);

        return $nama;
    }

    private function hapusFile(?string $nama): void
    {
        if ($nama && is_file(FCPATH . 'uploads/posters/' . $nama)) {
            @unlink(FCPATH . 'uploads/posters/' . $nama);
        }
    }
}
