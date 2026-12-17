<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-head">
    <div class="container">
        <h2 class="fw-bold mb-1">Halo, <?= esc(session('name')) ?> 👋</h2>
        <p class="mb-0 opacity-75">Ringkasan aktivitas pemesanan tiket Anda</p>
    </div>
</section>

<section class="section pt-4">
    <div class="container">
        <div class="row g-3 mb-4">
            <?php
            $kartu = [
                ['bi-receipt', 'Total Pesanan', (int) $stat['total'], 'primary'],
                ['bi-hourglass-split', 'Menunggu Bayar', (int) $stat['pending'], 'warning'],
                ['bi-ticket-perforated', 'Tiket Aktif', (int) $stat['tiket'], 'success'],
                ['bi-wallet2', 'Total Belanja', rupiah($stat['belanja']), 'info'],
            ];
            foreach ($kartu as [$ikon, $label, $nilai, $warna]): ?>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-<?= $warna ?>-subtle text-<?= $warna ?>-emphasis"><i class="bi <?= $ikon ?>"></i></div>
                        <div><small><?= $label ?></small><strong><?= $nilai ?></strong></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="panel">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Pesanan Terbaru</h5>
                <a href="<?= base_url('customer/bookings') ?>" class="link-more small">Lihat semua</a>
            </div>
            <?php if ($terbaru): ?>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Kode</th><th>Acara</th><th>Total</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($terbaru as $b): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($b['booking_code']) ?></td>
                                <td><?= esc($b['event_name']) ?><br><small class="text-muted"><?= tgl($b['event_date']) ?></small></td>
                                <td><?= rupiah($b['total_amount']) ?></td>
                                <td><?= status_badge($b['status']) ?></td>
                                <td class="text-end"><a href="<?= base_url('customer/bookings/' . $b['booking_code']) ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state"><i class="bi bi-ticket-perforated"></i><p class="mb-2">Belum ada pesanan.</p><a href="<?= base_url('events') ?>" class="btn btn-primary-tiketin btn-sm">Cari acara</a></div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
