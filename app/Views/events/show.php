<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$sisa   = max(0, (int) $event['quota'] - (int) $event['sold']);
$maks   = min((int) $event['max_per_order'], $sisa);
$lewat  = $event['event_date'] < date('Y-m-d');
$poster = poster_url($event['poster']);
$biaya  = config('Tiketin')->adminFee;
?>
<section class="section">
    <div class="container">
        <nav class="small mb-3"><a href="<?= base_url('events') ?>"><i class="bi bi-arrow-left"></i> Kembali ke daftar acara</a></nav>

        <div class="row g-4">
            <div class="col-lg-8">
                <?php if ($poster): ?>
                    <div class="detail-poster has-img" style="background-image:url('<?= esc($poster, 'attr') ?>')"></div>
                <?php else: ?>
                    <div class="detail-poster tone-<?= ($event['id'] % 4) + 1 ?>"><i class="bi <?= esc($event['icon'], 'attr') ?>"></i></div>
                <?php endif; ?>

                <span class="badge bg-primary-subtle text-primary mt-4"><?= esc($event['category_name']) ?></span>
                <h1 class="fw-bold text-primary-tiketin mt-2"><?= esc($event['event_name']) ?></h1>

                <div class="row g-3 my-3">
                    <div class="col-sm-6"><div class="info-pill"><i class="bi bi-calendar-event"></i><div><small>Tanggal</small><strong><?= tgl($event['event_date']) ?></strong></div></div></div>
                    <div class="col-sm-6"><div class="info-pill"><i class="bi bi-clock"></i><div><small>Waktu</small><strong><?= esc(substr($event['start_time'], 0, 5)) ?> WIB</strong></div></div></div>
                    <div class="col-12"><div class="info-pill"><i class="bi bi-geo-alt"></i><div><small>Lokasi</small><strong><?= esc($event['venue']) ?></strong></div></div></div>
                </div>

                <h5 class="fw-bold mt-4">Tentang Acara</h5>
                <p class="text-secondary" style="white-space:pre-line"><?= esc($event['description'] ?: 'Belum ada deskripsi.') ?></p>
            </div>

            <div class="col-lg-4">
                <div class="order-card">
                    <small class="text-muted">Harga tiket</small>
                    <div class="price fs-3"><?= $event['price'] > 0 ? rupiah($event['price']) : 'Gratis' ?></div>
                    <small class="<?= $sisa > 0 ? 'text-muted' : 'text-danger fw-semibold' ?>">
                        <?= $sisa > 0 ? 'Sisa ' . $sisa . ' dari ' . $event['quota'] . ' tiket' : 'Tiket habis' ?>
                    </small>
                    <hr>

                    <?php if ($lewat): ?>
                        <div class="alert alert-secondary mb-0">Acara ini sudah berlalu.</div>
                    <?php elseif ($sisa < 1): ?>
                        <button class="btn btn-secondary w-100" disabled>Tiket Habis</button>
                    <?php elseif (! session('logged_in')): ?>
                        <a href="<?= base_url('login') ?>" class="btn btn-accent w-100 fw-semibold">Masuk untuk Memesan</a>
                        <p class="small text-muted mt-2 mb-0 text-center">Belum punya akun? <a href="<?= base_url('register') ?>">Daftar</a></p>
                    <?php elseif (session('role') !== 'customer'): ?>
                        <div class="alert alert-info mb-0 small">Akun admin tidak dapat memesan tiket. Gunakan akun customer.</div>
                    <?php else: ?>
                        <form action="<?= base_url('customer/bookings') ?>" method="post" id="formPesan">
                            <?= csrf_field() ?>
                            <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                            <label class="form-label fw-semibold">Jumlah tiket</label>
                            <select name="quantity" id="qty" class="form-select mb-3">
                                <?php for ($i = 1; $i <= $maks; $i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?> tiket</option>
                                <?php endfor; ?>
                            </select>
                            <div class="small">
                                <div class="d-flex justify-content-between"><span>Subtotal</span><span id="sub">-</span></div>
                                <div class="d-flex justify-content-between"><span>Biaya admin</span><span id="fee">-</span></div>
                                <div class="d-flex justify-content-between fw-bold fs-6 mt-2"><span>Total</span><span id="tot">-</span></div>
                            </div>
                            <button class="btn btn-accent w-100 fw-semibold mt-3">Pesan Sekarang</button>
                            <p class="small text-muted mt-2 mb-0">Maks. <?= $event['max_per_order'] ?> tiket per transaksi.</p>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const qty = document.getElementById('qty');
    if (!qty) return;
    const harga = <?= (int) $event['price'] ?>, admin = <?= (int) $biaya ?>;
    const rp = n => 'Rp' + n.toLocaleString('id-ID');
    function hitung() {
        const sub = harga * parseInt(qty.value || 1), fee = sub > 0 ? admin : 0;
        document.getElementById('sub').textContent = rp(sub);
        document.getElementById('fee').textContent = rp(fee);
        document.getElementById('tot').textContent = rp(sub + fee);
    }
    qty.addEventListener('change', hitung);
    hitung();
})();
</script>
<?= $this->endSection() ?>
