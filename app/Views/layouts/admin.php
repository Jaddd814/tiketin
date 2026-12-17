<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Admin - TIKETIN') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="admin-body">
<?php
$menu = [
    ['admin/dashboard', 'bi-speedometer2', 'Dashboard'],
    ['admin/events', 'bi-calendar-event', 'Acara'],
    ['admin/categories', 'bi-tags', 'Kategori Acara'],
    ['admin/bookings', 'bi-receipt', 'Transaksi'],
    ['admin/reports', 'bi-file-earmark-pdf', 'Laporan'],
];
$uri = uri_string();
?>
<div class="admin-top d-lg-none">
    <button class="btn btn-link text-white fs-3 p-0" data-bs-toggle="offcanvas" data-bs-target="#sidebar"><i class="bi bi-list"></i></button>
    <span class="fw-bold text-white"><i class="bi bi-ticket-perforated-fill text-accent me-1"></i>TIKETIN</span>
    <span></span>
</div>

<div class="offcanvas-lg offcanvas-start admin-sidebar" tabindex="-1" id="sidebar">
    <div class="offcanvas-header d-lg-none">
        <h5 class="text-white mb-0">Menu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"></button>
    </div>
    <div class="offcanvas-body flex-column p-0">
        <a href="<?= base_url('admin/dashboard') ?>" class="side-brand d-none d-lg-block"><i class="bi bi-ticket-perforated-fill text-accent me-1"></i>TIKETIN</a>
        <nav class="side-nav">
            <?php foreach ($menu as [$url, $ikon, $label]): ?>
                <a href="<?= base_url($url) ?>" class="<?= str_starts_with($uri, $url) ? 'active' : '' ?>"><i class="bi <?= $ikon ?>"></i><?= $label ?></a>
            <?php endforeach; ?>
            <a href="<?= base_url('/') ?>" target="_blank"><i class="bi bi-box-arrow-up-right"></i>Lihat Website</a>
        </nav>
        <div class="side-user mt-auto">
            <div class="text-white small mb-2"><i class="bi bi-person-circle me-1"></i><?= esc(session('name')) ?><br><span class="opacity-75">Administrator</span></div>
            <form action="<?= base_url('logout') ?>" method="post" class="m-0">
                <?= csrf_field() ?>
                <button class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-left me-1"></i>Keluar</button>
            </form>
        </div>
    </div>
</div>

<main class="admin-main">
    <?= view('partials/flash') ?>
    <?= $this->renderSection('content') ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
