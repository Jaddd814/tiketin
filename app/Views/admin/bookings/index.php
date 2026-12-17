<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h3 class="fw-bold text-primary-tiketin mb-1">Transaksi</h3>
<p class="text-muted">Seluruh pemesanan tiket dari pelanggan</p>

<form method="get" class="filter-bar mb-3">
    <div class="row g-2">
        <div class="col-md-6"><input type="text" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari kode booking / pelanggan / acara..."></div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                <?php foreach (['pending' => 'Menunggu Bayar', 'paid' => 'Lunas', 'expired' => 'Kedaluwarsa', 'cancelled' => 'Dibatalkan'] as $k => $l): ?>
                    <option value="<?= $k ?>" <?= $status === $k ? 'selected' : '' ?>><?= $l ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-grid"><button class="btn btn-primary-tiketin"><i class="bi bi-search me-1"></i>Cari</button></div>
    </div>
</form>

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Acara</th><th>Qty</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($b['booking_code']) ?><br><small class="text-muted"><?= tgl($b['created_at'], true) ?></small></td>
                    <td><?= esc($b['pelanggan']) ?><br><small class="text-muted"><?= esc($b['email']) ?></small></td>
                    <td><?= esc($b['event_name']) ?></td>
                    <td><?= $b['quantity'] ?></td>
                    <td><?= rupiah($b['total_amount']) ?><?php if ($b['payment_method']): ?><br><small class="text-muted"><?= esc($b['payment_method']) ?></small><?php endif; ?></td>
                    <td><?= status_badge($b['status']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $bookings): ?><tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-3 d-flex justify-content-center"><?= $pager->links() ?></div>
</div>
<?= $this->endSection() ?>
