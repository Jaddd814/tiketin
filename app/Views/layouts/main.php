<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'TIKETIN') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-tiketin sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url() ?>">
            <i class="bi bi-ticket-perforated-fill text-accent me-1"></i>TIKETIN
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-white fs-2"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="<?= base_url() ?>">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('events') ?>">Acara</a></li>
                <?php if (session('role') === 'customer'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('customer/dashboard') ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('customer/bookings') ?>">Pesanan Saya</a></li>
                <?php elseif (session('role') === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('admin/dashboard') ?>">Panel Admin</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/#cara-kerja') ?>">Cara Kerja</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex gap-2 align-items-center">
                <?php if (session('logged_in')): ?>
                    <span class="text-white small me-1"><i class="bi bi-person-circle me-1"></i><?= esc(session('name')) ?></span>
                    <form action="<?= base_url('logout') ?>" method="post" class="m-0">
                        <?= csrf_field() ?>
                        <button class="btn btn-outline-light btn-sm px-3">Keluar</button>
                    </form>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-light btn-sm px-3">Masuk</a>
                    <a href="<?= base_url('register') ?>" class="btn btn-accent btn-sm px-3">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<?php if (session('success') || session('error') || session('errors')): ?>
    <div class="container mt-3"><?= view('partials/flash') ?></div>
<?php endif; ?>

<?= $this->renderSection('content') ?>

<footer class="footer-tiketin">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-5">
                <h5 class="fw-bold text-white"><i class="bi bi-ticket-perforated-fill text-accent me-1"></i>TIKETIN</h5>
                <p class="mb-0">Platform pemesanan dan pengelolaan tiket digital yang mudah, aman, transparan, dan efisien.</p>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="text-white fw-semibold">Menu</h6>
                <ul class="list-unstyled mb-0">
                    <li><a href="<?= base_url() ?>">Beranda</a></li>
                    <li><a href="<?= base_url('events') ?>">Daftar Acara</a></li>
                    <li><a href="<?= base_url('login') ?>">Masuk</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <h6 class="text-white fw-semibold">Kontak</h6>
                <ul class="list-unstyled mb-0">
                    <li><i class="bi bi-envelope me-2"></i>halo@tiketin.test</li>
                    <li><i class="bi bi-geo-alt me-2"></i>Surabaya, Indonesia</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center small mb-0">&copy; <?= date('Y') ?> TIKETIN. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
