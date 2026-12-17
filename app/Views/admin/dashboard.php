<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h3 class="fw-bold text-primary-tiketin mb-1">Dashboard</h3>
<p class="text-muted">Ringkasan penjualan TIKETIN</p>

<div class="row g-3 mb-4">
    <?php
    $kartu = [
        ['bi-calendar-event', 'Total Acara', $stat['events'], 'primary'],
        ['bi-ticket-perforated', 'Tiket Terjual', $stat['tiket'], 'success'],
        ['bi-receipt', 'Transaksi Lunas', $stat['transaksi'], 'info'],
        ['bi-cash-stack', 'Pendapatan', rupiah($stat['pendapatan']), 'warning'],
    ];
    foreach ($kartu as [$ikon, $label, $nilai, $warna]): ?>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon bg-<?= $warna ?>-subtle text-<?= $warna ?>-emphasis"><i class="bi <?= $ikon ?>"></i></div>
                <div><small><?= $label ?></small><strong><?= $nilai ?></strong></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-8">
        <div class="panel h-100">
            <h6 class="fw-bold mb-3">Pendapatan 7 Hari Terakhir</h6>
            <div style="position:relative;height:280px"><canvas id="chartJual"></canvas></div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel h-100">
            <h6 class="fw-bold mb-3">Acara Terpopuler</h6>
            <?php foreach ($populer as $p): $persen = $p['quota'] > 0 ? round($p['sold'] / $p['quota'] * 100) : 0; ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small"><span class="fw-semibold"><?= esc($p['event_name']) ?></span><span><?= $p['sold'] ?>/<?= $p['quota'] ?></span></div>
                    <div class="progress" style="height:8px"><div class="progress-bar" style="width:<?= $persen ?>%"></div></div>
                </div>
            <?php endforeach; ?>
            <?php if (! $populer): ?><p class="text-muted small mb-0">Belum ada data.</p><?php endif; ?>
        </div>
    </div>
</div>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Transaksi Terbaru</h6>
        <a href="<?= base_url('admin/bookings') ?>" class="link-more small">Lihat semua</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Acara</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($terbaru as $t): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($t['booking_code']) ?></td>
                    <td><?= esc($t['pelanggan']) ?></td>
                    <td><?= esc($t['event_name']) ?></td>
                    <td><?= rupiah($t['total_amount']) ?></td>
                    <td><?= status_badge($t['status']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $terbaru): ?><tr><td colspan="5" class="text-center text-muted py-4">Belum ada transaksi.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartJual'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($chart['label']) ?>,
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: <?= json_encode($chart['pendapatan']) ?>,
            backgroundColor: '#2563EB', borderRadius: 6
        }, {
            label: 'Tiket terjual',
            data: <?= json_encode($chart['jumlah']) ?>,
            type: 'line', borderColor: '#F59E0B', backgroundColor: '#F59E0B', yAxisID: 'y1', tension: .3
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => 'Rp' + v.toLocaleString('id-ID') } },
            y1: { position: 'right', beginAtZero: true, grid: { drawOnChartArea: false }, ticks: { precision: 0 } }
        }
    }
});
</script>
<?= $this->endSection() ?>
