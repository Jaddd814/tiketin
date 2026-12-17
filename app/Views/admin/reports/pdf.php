<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1e293b; }
    h1 { font-size: 18px; margin: 0; color: #123B72; }
    .sub { color: #64748b; margin: 2px 0 14px; }
    .meta td { padding: 2px 8px 2px 0; font-size: 11px; }
    table.data { width: 100%; border-collapse: collapse; margin-top: 12px; }
    table.data th { background: #123B72; color: #fff; padding: 7px 6px; text-align: left; font-size: 10.5px; }
    table.data td { border-bottom: 1px solid #e2e8f0; padding: 6px; }
    table.data tr:nth-child(even) td { background: #f8fafc; }
    .r { text-align: right; }
    .total td { font-weight: bold; background: #fef3c7 !important; border-top: 2px solid #F59E0B; }
    .foot { margin-top: 24px; font-size: 10px; color: #64748b; }
</style>
</head>
<body>
    <h1>LAPORAN PENJUALAN TIKET</h1>
    <div class="sub">TIKETIN - Online Ticket Booking &amp; Management System</div>

    <table class="meta">
        <tr><td>Periode</td><td>: <?= $filter['from'] ? tgl($filter['from']) : 'Awal' ?> s/d <?= $filter['to'] ? tgl($filter['to']) : 'Sekarang' ?></td></tr>
        <tr><td>Acara</td><td>: <?= esc($namaAcara) ?></td></tr>
        <tr><td>Dicetak</td><td>: <?= tgl(date('Y-m-d H:i:s'), true) ?> oleh <?= esc($dicetakOleh) ?></td></tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th width="4%">No</th><th width="15%">Tanggal Bayar</th><th width="14%">Kode Booking</th>
                <th>Acara</th><th width="15%">Pelanggan</th><th width="5%">Qty</th><th width="13%" class="r">Total</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $i => $r): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= tgl($r['paid_at'], true) ?></td>
                <td><?= esc($r['booking_code']) ?></td>
                <td><?= esc($r['event_name']) ?></td>
                <td><?= esc($r['pelanggan']) ?></td>
                <td><?= $r['quantity'] ?></td>
                <td class="r"><?= rupiah($r['total_amount']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (! $rows): ?><tr><td colspan="7" style="text-align:center;padding:14px">Tidak ada data.</td></tr><?php endif; ?>
            <tr class="total">
                <td colspan="5" class="r">TOTAL (<?= $total['transaksi'] ?> transaksi)</td>
                <td><?= $total['tiket'] ?></td>
                <td class="r"><?= rupiah($total['pendapatan']) ?></td>
            </tr>
        </tbody>
    </table>

    <div class="foot">Dokumen ini dihasilkan otomatis oleh sistem TIKETIN.</div>
</body>
</html>
