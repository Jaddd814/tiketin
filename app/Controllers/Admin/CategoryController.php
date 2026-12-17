<?php

namespace App\Controllers\Admin;

use App\Controllers\AppController;
use App\Models\EventCategoryModel;

/** CRUD Kategori Acara (modul 2) */
class CategoryController extends AppController
{
    private const RULES = [
        'category_name' => 'required|min_length[3]|max_length[80]',
        'icon'          => 'required|max_length[50]',
    ];
    private const LABEL = ['category_name' => 'Nama kategori', 'icon' => 'Ikon'];

    public function index()
    {
        $model = new EventCategoryModel();
        $q     = trim((string) $this->request->getGet('q'));
        $query = $model->select('event_categories.*, (SELECT COUNT(*) FROM events e WHERE e.category_id = event_categories.id AND e.deleted_at IS NULL) AS jumlah_acara');

        if ($q !== '') {
            $query->like('category_name', $q);
        }

        return view('admin/categories/index', [
            'title' => 'Kategori Acara - TIKETIN', 'categories' => $query->orderBy('category_name')->findAll(), 'q' => $q,
        ]);
    }

    public function store()
    {
        if (! $this->cek(self::RULES, self::LABEL)) {
            return $this->kembaliDenganError();
        }

        (new EventCategoryModel())->insert([
            'category_name' => trim($this->request->getPost('category_name')),
            'icon'          => trim($this->request->getPost('icon')),
        ]);

        return redirect()->to(base_url('admin/categories'))->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin/categories/form', ['title' => 'Edit Kategori - TIKETIN', 'category' => $this->cari($id)]);
    }

    public function update(int $id)
    {
        $this->cari($id);

        if (! $this->cek(self::RULES, self::LABEL)) {
            return $this->kembaliDenganError();
        }

        (new EventCategoryModel())->update($id, [
            'category_name' => trim($this->request->getPost('category_name')),
            'icon'          => trim($this->request->getPost('icon')),
        ]);

        return redirect()->to(base_url('admin/categories'))->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $this->cari($id);

        // Cegah hapus kategori yang masih dipakai acara (termasuk yang diarsipkan, demi integritas FK)
        $dipakai = db_connect()->table('events')->where('category_id', $id)->countAllResults();
        if ($dipakai > 0) {
            return redirect()->back()->with('error', 'Kategori masih dipakai oleh ' . $dipakai . ' acara, tidak bisa dihapus.');
        }

        (new EventCategoryModel())->delete($id);

        return redirect()->to(base_url('admin/categories'))->with('success', 'Kategori dihapus.');
    }

    private function cari(int $id): array
    {
        $c = (new EventCategoryModel())->find($id);
        if (! $c) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return $c;
    }
}
