<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-7">
                <span class="hero-pill"><i class="bi bi-stars me-1"></i>Platform tiket digital terpercaya</span>
                <h1 class="hero-title">Temukan Acara Favoritmu,<br>Pesan Tiketnya <span class="text-accent">Sekarang</span></h1>
                <p class="hero-sub">Seminar, konser, festival, hingga kegiatan komunitas. Pesan tiket online, bayar mudah, dan dapatkan e-ticket dengan QR Code dalam hitungan menit.</p>

                <!-- Pencarian -->
                <form action="<?= base_url('events') ?>" method="get" class="search-box">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" name="q" class="form-control" placeholder="Cari nama acara...">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select name="category" class="form-select">
                                <option value="">Semua Kategori</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= esc($cat['name']) ?>"><?= esc($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-accent fw-semibold">Cari</button>
                        </div>
                    </div>
                </form>

                <div class="hero-stats">
                    <div><strong>500+</strong><span>Acara</span></div>
                    <div><strong>25rb+</strong><span>Tiket Terjual</span></div>
                    <div><strong>99%</strong><span>Uptime</span></div>
                </div>
            </div>

            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-ticket">
                    <div class="ht-top">
                        <small>E-TICKET</small>
                        <h5>Tech Summit 2027</h5>
                        <p class="mb-0"><i class="bi bi-calendar-event me-1"></i>15 Jan 2027 &bull; 09.00 WIB</p>
                    </div>
                    <div class="ht-divider"></div>
                    <div class="ht-bottom">
                        <i class="bi bi-qr-code"></i>
                        <small>Scan QR di pintu masuk</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KATEGORI -->
<section class="section">
    <div class="container">
        <div class="section-head text-center">
            <h2>Jelajahi Kategori</h2>
            <p>Pilih jenis acara sesuai minatmu</p>
        </div>
        <div class="row g-3 justify-content-center">
            <?php foreach ($categories as $cat): ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="<?= base_url('events?category=' . urlencode($cat['name'])) ?>" class="cat-card">
                        <i class="bi <?= esc($cat['icon']) ?>"></i>
                        <span><?= esc($cat['name']) ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- EVENT POPULER -->
<section class="section bg-white">
    <div class="container">
        <div class="section-head d-flex justify-content-between align-items-end flex-wrap gap-2">
            <div>
                <h2>Event Populer</h2>
                <p class="mb-0">Acara yang paling banyak diminati</p>
            </div>
            <a href="<?= base_url('events') ?>" class="link-more">Lihat semua <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            <?php foreach ($popularEvents as $event): ?>
                <?= view('partials/event_card', ['event' => $event]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- EVENT TERBARU -->
<section class="section">
    <div class="container">
        <div class="section-head d-flex justify-content-between align-items-end flex-wrap gap-2">
            <div>
                <h2>Event Terbaru</h2>
                <p class="mb-0">Baru dipublikasikan, amankan tiketmu lebih awal</p>
            </div>
            <a href="<?= base_url('events') ?>" class="link-more">Lihat semua <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            <?php foreach ($latestEvents as $event): ?>
                <?= view('partials/event_card', ['event' => $event]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CARA KERJA -->
<section class="section bg-white" id="cara-kerja">
    <div class="container">
        <div class="section-head text-center">
            <h2>Cara Memesan Tiket</h2>
            <p>Hanya 4 langkah mudah</p>
        </div>
        <div class="row g-4">
            <?php
            $steps = [
                ['bi-search', 'Cari Acara', 'Temukan acara yang kamu inginkan lewat pencarian dan kategori.'],
                ['bi-ticket-perforated', 'Pilih Tiket', 'Tentukan kategori tiket dan jumlah, lalu isi data pemesan.'],
                ['bi-credit-card', 'Bayar', 'Selesaikan pembayaran sebelum batas waktu yang ditentukan.'],
                ['bi-qr-code-scan', 'Dapatkan E-Ticket', 'Tiket dengan QR Code langsung terbit setelah pembayaran terverifikasi.'],
            ];
            foreach ($steps as $i => $s): ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="step-card">
                        <div class="step-num"><?= $i + 1 ?></div>
                        <i class="bi <?= $s[0] ?>"></i>
                        <h6><?= esc($s[1]) ?></h6>
                        <p><?= esc($s[2]) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section">
    <div class="container">
        <div class="cta-box text-center">
            <h2>Punya Acara? Kelola Bersama TIKETIN</h2>
            <p>Atur acara, kategori tiket, kuota, hingga laporan penjualan dalam satu dashboard.</p>
            <a href="<?= base_url('register') ?>" class="btn btn-accent btn-lg px-4 fw-semibold">Mulai Sekarang</a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>