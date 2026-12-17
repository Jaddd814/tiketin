<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="page-head">
    <div class="container">
        <h2 class="fw-bold mb-1">Daftar Acara</h2>
        <p class="mb-0 opacity-75">Cari dan filter acara sesuai kebutuhanmu</p>
    </div>
</section>

<section class="section pt-4">
    <div class="container">
        <form method="get" action="<?= base_url('events') ?>" class="filter-bar mb-4">
            <div class="row g-2">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari nama acara atau lokasi...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $kategori === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        <option value="">Tanggal terdekat</option>
                        <option value="murah" <?= $urut === 'murah' ? 'selected' : '' ?>>Harga termurah</option>
                        <option value="terbaru" <?= $urut === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary-tiketin">Terapkan</button>
                </div>
            </div>
        </form>

        <div class="row g-4">
            <?php foreach ($events as $event): ?>
                <?= view('partials/event_card', ['event' => $event]) ?>
            <?php endforeach; ?>
        </div>

        <?php if (! $events): ?>
            <div class="empty-state">
                <i class="bi bi-calendar-x"></i>
                <p class="mb-2">Tidak ada acara yang cocok dengan pencarian Anda.</p>
                <a href="<?= base_url('events') ?>" class="btn btn-outline-secondary btn-sm">Reset filter</a>
            </div>
        <?php endif; ?>

        <div class="mt-4 d-flex justify-content-center"><?= $pager->links() ?></div>
    </div>
</section>

<?= $this->endSection() ?>
