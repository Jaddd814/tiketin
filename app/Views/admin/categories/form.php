<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $errors = session('errors') ?? []; ?>
<h3 class="fw-bold text-primary-tiketin mb-3">Edit Kategori</h3>
<div class="panel" style="max-width:560px">
    <form action="<?= base_url('admin/categories/' . $category['id'] . '/update') ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kategori</label>
            <input type="text" name="category_name" value="<?= esc(old('category_name', $category['category_name'])) ?>" class="form-control <?= isset($errors['category_name']) ? 'is-invalid' : '' ?>">
            <div class="invalid-feedback"><?= esc($errors['category_name'] ?? '') ?></div>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Ikon (Bootstrap Icons)</label>
            <input type="text" name="icon" value="<?= esc(old('icon', $category['icon'])) ?>" class="form-control <?= isset($errors['icon']) ? 'is-invalid' : '' ?>">
            <div class="invalid-feedback"><?= esc($errors['icon'] ?? '') ?></div>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary-tiketin px-4"><i class="bi bi-save me-1"></i>Simpan</button>
            <a href="<?= base_url('admin/categories') ?>" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
