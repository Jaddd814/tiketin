<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<section class="page-head">
    <div class="container"><h2 class="fw-bold mb-1">Pesanan Saya</h2><p class="mb-0 opacity-75">Riwayat pemesanan dan e-ticket</p></div>
</section>

<section class="section pt-4">
    <div class="container">
        <form method="get" class="filter-bar mb-3">
            <div class="row g-2">
                <div class="col-8 col-md-4">
                    <select name="status" class="form-select">
                        <option value="">Semua status</option>
                        <?php foreach (['pending' => 'Menunggu Bayar', 'paid' => 'Lunas', 'expired' => 'Kedaluwarsa', 'cancelled' => 'Dibatalkan'] as $k => $v): ?>
                            <option value="<?= $k ?>" <?= $status === $k ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-4 col-md-2 d-grid"><button class="btn btn-primary-tiketin">Filter</button></div>
            </div>
        </form>

        <div class="panel">
            <?php if ($bookings): ?>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Kode</th><th>Acara</th><th>Qty</th><th>Total</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                        <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($b['booking_code']) ?><br><small class="text-muted"><?= tgl($b['created_at'], true) ?></small></td>
                                <td><?= esc($b['event_name']) ?><br><small class="text-muted"><?= tgl($b['event_date']) ?></small></td>
                                <td><?= $b['quantity'] ?></td>
                                <td><?= rupiah($b['total_amount']) ?></td>
                                <td><?= status_badge($b['status']) ?></td>
                                <td class="text-end"><a href="<?= base_url('customer/bookings/' . $b['booking_code']) ?>" class="btn btn-sm btn-outline-primary">
                                    <?= $b['status'] === 'paid' ? 'E-Ticket' : ($b['status'] === 'pending' ? 'Bayar' : 'Detail') ?></a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-3 d-flex justify-content-center"><?= $pager->links() ?></div>
            <?php else: ?>
                <div class="empty-state"><i class="bi bi-inbox"></i><p class="mb-0">Tidak ada pesanan.</p></div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
