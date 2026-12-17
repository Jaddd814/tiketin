<?php

if (! function_exists('rupiah')) {
    function rupiah($angka): string
    {
        return 'Rp' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('tgl')) {
    /** 2027-01-15 -> 15 Jan 2027 */
    function tgl(?string $tanggal, bool $denganJam = false): string
    {
        if (! $tanggal) {
            return '-';
        }
        $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $t     = strtotime($tanggal);
        $out   = date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);

        return $denganJam ? $out . ', ' . date('H:i', $t) : $out;
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        $map = [
            'pending'   => ['warning text-dark', 'Menunggu Bayar'],
            'paid'      => ['success', 'Lunas'],
            'expired'   => ['secondary', 'Kedaluwarsa'],
            'cancelled' => ['danger', 'Dibatalkan'],
            'draft'     => ['secondary', 'Draft'],
            'published' => ['success', 'Terbit'],
        ];
        [$kelas, $label] = $map[$status] ?? ['secondary', ucfirst($status)];

        return '<span class="badge bg-' . $kelas . '">' . esc($label) . '</span>';
    }
}

if (! function_exists('poster_url')) {
    function poster_url(?string $poster): ?string
    {
        return $poster ? base_url('uploads/posters/' . $poster) : null;
    }
}
