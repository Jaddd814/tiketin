<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-head">
    <div class="container"><h2 class="fw-bold mb-1">Pesanan <?= esc($booking['booking_code']) ?></h2><p class="mb-0 opacity-75"><?= status_badge($booking['status']) ?></p></div>
</section>

<section class="section pt-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="panel mb-4">
                    <h5 class="fw-bold mb-3">Rincian Pesanan</h5>
                    <table class="table table-borderless mb-0">
                        <tr><td class="text-muted" width="40%">Acara</td><td class="fw-semibold"><?= esc($event['event_name']) ?></td></tr>
                        <tr><td class="text-muted">Jadwal</td><td><?= tgl($event['event_date']) ?>, <?= esc(substr($event['start_time'], 0, 5)) ?> WIB</td></tr>
                        <tr><td class="text-muted">Lokasi</td><td><?= esc($event['venue']) ?></td></tr>
                        <tr><td class="text-muted">Jumlah tiket</td><td><?= $booking['quantity'] ?> x <?= rupiah($booking['unit_price']) ?></td></tr>
                        <tr><td class="text-muted">Biaya admin</td><td><?= rupiah($biaya) ?></td></tr>
                        <tr><td class="text-muted">Total</td><td class="fw-bold fs-5 text-primary-tiketin"><?= rupiah($booking['total_amount']) ?></td></tr>
                        <?php if ($booking['status'] === 'paid'): ?>
                            <tr><td class="text-muted">Dibayar</td><td><?= tgl($booking['paid_at'], true) ?> via <?= esc($booking['payment_method']) ?></td></tr>
                        <?php endif; ?>
                    </table>
                </div>

                <?php if ($booking['status'] === 'pending'): ?>
                    <div class="panel">
                        <h5 class="fw-bold mb-1">Pembayaran</h5>
                        <p class="text-muted small">Bayar sebelum <strong><?= date('H:i', $batas) ?> WIB</strong>
                            (<span id="sisa" data-batas="<?= $batas ?>"></span>), jika tidak pesanan otomatis kedaluwarsa.</p>
                        <div class="alert alert-warning small"><i class="bi bi-info-circle me-1"></i>Mode simulasi: pembayaran langsung dianggap berhasil (belum terhubung payment gateway).</div>
                        <form action="<?= base_url('customer/bookings/' . $booking['booking_code'] . '/pay') ?>" method="post" class="mb-2">
                            <?= csrf_field() ?>
                            <div class="row g-2">
                                <div class="col-sm-8">
                                    <select name="payment_method" class="form-select" required>
                                        <?php foreach ($metode as $m): ?><option><?= esc($m) ?></option><?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-sm-4 d-grid"><button class="btn btn-accent fw-semibold">Bayar Sekarang</button></div>
                            </div>
                        </form>
                        <form action="<?= base_url('customer/bookings/' . $booking['booking_code'] . '/cancel') ?>" method="post" onsubmit="return confirm('Batalkan pesanan ini?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-link text-danger p-0 small">Batalkan pesanan</button>
                        </form>
                    </div>
                <?php elseif ($booking['status'] !== 'paid'): ?>
                    <div class="alert alert-secondary">Pesanan ini <?= $booking['status'] === 'expired' ? 'kedaluwarsa' : 'dibatalkan' ?>. Stok tiket sudah dikembalikan.
                        <a href="<?= base_url('events/' . $event['slug']) ?>">Pesan lagi</a></div>
                <?php endif; ?>
            </div>

            <?php if ($booking['status'] === 'paid'): ?>
            <div class="col-lg-5">
                <div class="eticket" id="eticket">
                    <div class="et-top">
                        <small>E-TICKET</small>
                        <h5><?= esc($event['event_name']) ?></h5>
                        <p class="mb-1"><i class="bi bi-calendar-event me-1"></i><?= tgl($event['event_date']) ?>, <?= esc(substr($event['start_time'], 0, 5)) ?> WIB</p>
                        <p class="mb-0"><i class="bi bi-geo-alt me-1"></i><?= esc($event['venue']) ?></p>
                    </div>
                    <div class="ht-divider"></div>
                    <div class="et-bottom">
                        <div id="qrcode" class="mb-2"></div>
                        <div class="fw-bold fs-5 letter"><?= esc($booking['ticket_code']) ?></div>
                        <small class="text-muted d-block">Pemegang: <?= esc(session('name')) ?></small>
                        <small class="text-muted d-block"><?= $booking['quantity'] ?> tiket &bull; <?= esc($booking['booking_code']) ?></small>
                    </div>
                </div>
                <button class="btn btn-outline-primary w-100 mt-3" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak / Simpan PDF</button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($booking['status'] === 'paid'): ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
new QRCode(document.getElementById('qrcode'), {
    text: <?= json_encode($booking['ticket_code'] . '|' . $booking['booking_code']) ?>,
    width: 170, height: 170, colorDark: '#123B72'
});
</script>
<?php endif; ?>
<?php if ($booking['status'] === 'pending'): ?>
<script>
(function () {
    const el = document.getElementById('sisa'); if (!el) return;
    const batas = parseInt(el.dataset.batas) * 1000;
    function tick() {
        const s = Math.max(0, Math.floor((batas - Date.now()) / 1000));
        el.textContent = 'sisa ' + Math.floor(s / 60) + ' mnt ' + (s % 60) + ' dtk';
        if (s === 0) el.textContent = 'waktu habis, muat ulang halaman';
    }
    tick(); setInterval(tick, 1000);
})();
</script>
<?php endif; ?>
<?= $this->endSection() ?>
