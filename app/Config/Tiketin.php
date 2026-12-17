<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Tiketin extends BaseConfig
{
    // Biaya admin per transaksi (Rp). Gratis jika total tiket Rp0.
    public int $adminFee = 5000;

    // Batas waktu pembayaran (menit). Lewat dari ini booking otomatis Expired.
    public int $paymentTimeout = 15;

    public array $paymentMethods = ['QRIS', 'Virtual Account', 'E-Wallet', 'Transfer Bank'];
}
