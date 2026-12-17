<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $errors = session('errors') ?? []; ?>
<section class="auth-wrap">
    <div class="auth-card">
        <div class="text-center mb-4">
            <i class="bi bi-person-plus-fill text-accent fs-1"></i>
            <h3 class="fw-bold text-primary-tiketin mb-1">Buat Akun Baru</h3>
            <p class="text-muted small mb-0">Daftar gratis dan mulai pesan tiket</p>
        </div>

        <form action="<?= base_url('auth/register') ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <?php
            $fields = [
                ['name', 'Nama Lengkap', 'text', 'Nama lengkap'],
                ['email', 'Email', 'email', 'nama@email.com'],
                ['phone', 'No. HP (opsional)', 'text', '08xxxxxxxxxx'],
            ];
            foreach ($fields as [$n, $label, $type, $ph]): ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold"><?= $label ?></label>
                    <input type="<?= $type ?>" name="<?= $n ?>" value="<?= esc(old($n)) ?>" placeholder="<?= $ph ?>" class="form-control <?= isset($errors[$n]) ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= esc($errors[$n] ?? '') ?></div>
                </div>
            <?php endforeach; ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" placeholder="Minimal 6 karakter">
                <div class="invalid-feedback"><?= esc($errors['password'] ?? '') ?></div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Konfirmasi Password</label>
                <input type="password" name="password_confirm" class="form-control <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>" placeholder="Ulangi password">
                <div class="invalid-feedback"><?= esc($errors['password_confirm'] ?? '') ?></div>
            </div>
            <button class="btn btn-primary-tiketin w-100 py-2 fw-semibold">Daftar</button>
        </form>
        <p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk</a></p>
    </div>
</section>
<?= $this->endSection() ?>
