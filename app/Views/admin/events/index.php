<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div><h3 class="fw-bold text-primary-tiketin mb-0">Kelola Acara</h3><p class="text-muted mb-0">Tambah, ubah, dan hapus acara</p></div>
    <a href="<?= base_url('admin/events/create') ?>" class="btn btn-primary-tiketin"><i class="bi bi-plus-lg me-1"></i>Tambah Acara</a>
</div>

<form method="get" class="filter-bar mb-3">
    <div class="row g-2">
        <div class="col-md-6"><input type="text" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari nama acara / lokasi..."></div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Terbit</option>
                <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
            </select>
        </div>
        <div class="col-md-3 d-grid"><button class="btn btn-primary-tiketin"><i class="bi bi-search me-1"></i>Cari</button></div>
    </div>
</form>

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Acara</th><th>Jadwal</th><th>Harga</th><th>Terjual</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($events as $e): ?>
                <tr>
                    <td><span class="fw-semibold"><?= esc($e['event_name']) ?></span><br><small class="text-muted"><?= esc($e['category_name']) ?> &bull; <?= esc($e['venue']) ?></small></td>
                    <td><?= tgl($e['event_date']) ?><br><small class="text-muted"><?= esc(substr($e['start_time'], 0, 5)) ?> WIB</small></td>
                    <td><?= $e['price'] > 0 ? rupiah($e['price']) : 'Gratis' ?></td>
                    <td><?= $e['sold'] ?> / <?= $e['quota'] ?></td>
                    <td><?= status_badge($e['status']) ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= base_url('admin/events/' . $e['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="<?= base_url('admin/events/' . $e['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus acara ini?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $events): ?><tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-3 d-flex justify-content-center"><?= $pager->links() ?></div>
</div>
<?= $this->endSection() ?>
