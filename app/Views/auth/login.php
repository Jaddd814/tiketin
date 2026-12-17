<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $errors = session('errors') ?? []; ?>
<section class="auth-wrap">
    <div class="auth-card">
        <div class="text-center mb-4">
            <i class="bi bi-ticket-perforated-fill text-accent fs-1"></i>
            <h3 class="fw-bold text-primary-tiketin mb-1">Masuk ke TIKETIN</h3>
            <p class="text-muted small mb-0">Gunakan email dan password akun Anda</p>
        </div>

        <form action="<?= base_url('auth/login') ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" value="<?= esc(old('email')) ?>" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" placeholder="nama@email.com" autofocus>
                <div class="invalid-feedback"><?= esc($errors['email'] ?? '') ?></div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" placeholder="Password">
                <div class="invalid-feedback"><?= esc($errors['password'] ?? '') ?></div>
            </div>
            <button class="btn btn-primary-tiketin w-100 py-2 fw-semibold">Masuk</button>
        </form>

        <p class="text-center small mt-3 mb-0">Belum punya akun? <a href="<?= base_url('register') ?>">Daftar</a></p>
        <div class="demo-box mt-4">
            <strong>Akun demo</strong><br>
            Admin: admin@tiketin.test / admin123<br>
            Customer: user@tiketin.test / user123
        </div>
    </div>
</section>
<?= $this->endSection() ?>
