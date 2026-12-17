<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $errors = session('errors') ?? []; ?>
<h3 class="fw-bold text-primary-tiketin mb-1">Kategori Acara</h3>
<p class="text-muted">Kelola kategori untuk mengelompokkan acara</p>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="panel">
            <h6 class="fw-bold mb-3">Tambah Kategori</h6>
            <form action="<?= base_url('admin/categories/store') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kategori</label>
                    <input type="text" name="category_name" value="<?= esc(old('category_name')) ?>" class="form-control <?= isset($errors['category_name']) ? 'is-invalid' : '' ?>" placeholder="Contoh: Olahraga">
                    <div class="invalid-feedback"><?= esc($errors['category_name'] ?? '') ?></div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Ikon (Bootstrap Icons)</label>
                    <input type="text" name="icon" value="<?= esc(old('icon', 'bi-calendar-event')) ?>" class="form-control <?= isset($errors['icon']) ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= esc($errors['icon'] ?? '') ?></div>
                    <div class="form-text">Contoh: bi-music-note-beamed, bi-trophy. Cari di icons.getbootstrap.com</div>
                </div>
                <button class="btn btn-primary-tiketin w-100"><i class="bi bi-plus-lg me-1"></i>Tambah</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <form method="get" class="filter-bar mb-3">
            <div class="row g-2">
                <div class="col-8"><input type="text" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari kategori..."></div>
                <div class="col-4 d-grid"><button class="btn btn-primary-tiketin">Cari</button></div>
            </div>
        </form>
        <div class="panel">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Ikon</th><th>Nama</th><th>Jumlah Acara</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                    <?php foreach ($categories as $c): ?>
                        <tr>
                            <td><i class="bi <?= esc($c['icon'], 'attr') ?> fs-4 text-primary"></i></td>
                            <td class="fw-semibold"><?= esc($c['category_name']) ?></td>
                            <td><?= $c['jumlah_acara'] ?></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= base_url('admin/categories/' . $c['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form action="<?= base_url('admin/categories/' . $c['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (! $categories): ?><tr><td colspan="4" class="text-center text-muted py-4">Tidak ada data.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
