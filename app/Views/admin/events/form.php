<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$edit   = $event !== null;
$errors = session('errors') ?? [];
$v      = static fn (string $k, $default = '') => old($k, $event[$k] ?? $default);
$cls    = static fn (string $k) => isset($errors[$k]) ? 'is-invalid' : '';
$err    = static fn (string $k) => '<div class="invalid-feedback">' . esc($errors[$k] ?? '') . '</div>';
?>
<h3 class="fw-bold text-primary-tiketin mb-1"><?= $edit ? 'Edit Acara' : 'Tambah Acara' ?></h3>
<p class="text-muted">Lengkapi data acara di bawah ini</p>

<div class="panel">
    <form action="<?= base_url($edit ? 'admin/events/' . $event['id'] . '/update' : 'admin/events/store') ?>" method="post" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold">Nama Acara</label>
                <input type="text" name="event_name" value="<?= esc($v('event_name')) ?>" class="form-control <?= $cls('event_name') ?>">
                <?= $err('event_name') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="category_id" class="form-select <?= $cls('category_id') ?>">
                    <option value="">-- Pilih --</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= (string) $v('category_id') === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $err('category_id') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tanggal</label>
                <input type="date" name="event_date" value="<?= esc($v('event_date')) ?>" class="form-control <?= $cls('event_date') ?>">
                <?= $err('event_date') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Jam Mulai</label>
                <input type="time" name="start_time" value="<?= esc(substr((string) $v('start_time'), 0, 5)) ?>" class="form-control <?= $cls('start_time') ?>">
                <?= $err('start_time') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select <?= $cls('status') ?>">
                    <option value="draft" <?= $v('status', 'draft') === 'draft' ? 'selected' : '' ?>>Draft (disembunyikan)</option>
                    <option value="published" <?= $v('status') === 'published' ? 'selected' : '' ?>>Terbit (tampil di website)</option>
                </select>
                <?= $err('status') ?>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Lokasi / Venue</label>
                <input type="text" name="venue" value="<?= esc($v('venue')) ?>" class="form-control <?= $cls('venue') ?>">
                <?= $err('venue') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Harga Tiket (Rp)</label>
                <input type="number" min="0" name="price" value="<?= esc($v('price', 0)) ?>" class="form-control <?= $cls('price') ?>">
                <div class="form-text">Isi 0 untuk acara gratis.</div>
                <?= $err('price') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kuota Tiket</label>
                <input type="number" min="1" name="quota" value="<?= esc($v('quota', 100)) ?>" class="form-control <?= $cls('quota') ?>">
                <?= $err('quota') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Maks. Beli per Transaksi</label>
                <input type="number" min="1" max="20" name="max_per_order" value="<?= esc($v('max_per_order', 5)) ?>" class="form-control <?= $cls('max_per_order') ?>">
                <?= $err('max_per_order') ?>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="description" rows="5" class="form-control <?= $cls('description') ?>"><?= esc($v('description')) ?></textarea>
                <?= $err('description') ?>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Poster (opsional, JPG/PNG/WEBP maks 2 MB)</label>
                <input type="file" name="poster" accept="image/png,image/jpeg,image/webp" class="form-control <?= $cls('poster') ?>">
                <?= $err('poster') ?>
                <?php if ($edit && $event['poster']): ?>
                    <img src="<?= esc(poster_url($event['poster']), 'attr') ?>" class="mt-2 rounded border" style="max-height:120px" alt="Poster saat ini">
                <?php endif; ?>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary-tiketin px-4"><i class="bi bi-save me-1"></i>Simpan</button>
            <a href="<?= base_url('admin/events') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
