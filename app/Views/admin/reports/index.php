<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h3 class="fw-bold text-primary-tiketin mb-1">Laporan Penjualan</h3>
<p class="text-muted">Transaksi lunas berdasarkan periode dan acara</p>

<form method="get" class="filter-bar mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label small mb-1">Dari tanggal</label><input type="date" name="from" value="<?= esc($filter['from']) ?>" class="form-control"></div>
        <div class="col-md-3"><label class="form-label small mb-1">Sampai tanggal</label><input type="date" name="to" value="<?= esc($filter['to']) ?>" class="form-control"></div>
        <div class="col-md-3">
            <label class="form-label small mb-1">Acara</label>
            <select name="event_id" class="form-select">
                <option value="">Semua acara</option>
                <?php foreach ($events as $e): ?>
                    <option value="<?= $e['id'] ?>" <?= $filter['event_id'] === (int) $e['id'] ? 'selected' : '' ?>><?= esc($e['event_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-grid"><button class="btn btn-primary-tiketin"><i class="bi bi-funnel me-1"></i>Tampilkan</button></div>
    </div>
</form>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="stat-card"><div class="stat-icon bg-info-subtle text-info-emphasis"><i class="bi bi-receipt"></i></div><div><small>Transaksi</small><strong><?= $total['transaksi'] ?></strong></div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="stat-icon bg-success-subtle text-success-emphasis"><i class="bi bi-ticket-perforated"></i></div><div><small>Tiket Terjual</small><strong><?= $total['tiket'] ?></strong></div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="stat-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-cash-stack"></i></div><div><small>Pendapatan</small><strong><?= rupiah($total['pendapatan']) ?></strong></div></div></div>
</div>

<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h6 class="fw-bold mb-0">Rincian Transaksi</h6>
        <a href="<?= base_url('admin/reports/pdf?' . http_build_query($filter)) ?>" class="btn btn-danger btn-sm <?= $total['transaksi'] ? '' : 'disabled' ?>">
            <i class="bi bi-file-earmark-pdf me-1"></i>Unduh PDF
        </a>
    </div>
    <?php if (! $pdfAda): ?>
        <div class="alert alert-warning small">Library PDF belum terpasang. Jalankan <code>composer require dompdf/dompdf</code> di folder project.</div>
    <?php endif; ?>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Tanggal Bayar</th><th>Kode</th><th>Acara</th><th>Pelanggan</th><th>Qty</th><th class="text-end">Total</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= tgl($r['paid_at'], true) ?></td>
                    <td class="fw-semibold"><?= esc($r['booking_code']) ?></td>
                    <td><?= esc($r['event_name']) ?></td>
                    <td><?= esc($r['pelanggan']) ?></td>
                    <td><?= $r['quantity'] ?></td>
                    <td class="text-end"><?= rupiah($r['total_amount']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $rows): ?><tr><td colspan="6" class="text-center text-muted py-4">Tidak ada transaksi pada filter ini.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
