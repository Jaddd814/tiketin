# TIKETIN - Aplikasi Pemesanan Tiket Online

Aplikasi web pemesanan tiket berbasis **CodeIgniter 4**, **MySQL**, dan **Bootstrap 5**.
Final Project Web Framework (PBL).

## Fitur Wajib

| Fitur | Implementasi |
|---|---|
| Authentication | Register, login, logout (password di-hash, session diregenerasi saat login) |
| CRUD (min. 2 modul) | **Acara** dan **Kategori Acara** (admin), **Pesanan** (customer: buat & batalkan) |
| Multi role | **Admin** dan **Customer** (filter `role` pada route) |
| Laporan PDF | Laporan penjualan tiket per periode/acara (Dompdf) |
| Dashboard statistik | Kartu ringkasan + grafik Chart.js (admin), ringkasan pesanan (customer) |
| Pencarian & filter | Acara (kata kunci, kategori, urutan), transaksi, laporan |
| Responsif | Bootstrap 5, sidebar admin berupa offcanvas di mobile |
| Validasi input | Validasi sisi server dengan pesan Bahasa Indonesia |

## Fitur Tambahan

- Pemesanan tiket dengan **stok atomik** (database transaction + row lock, anti overselling)
- Batas bayar 15 menit; pesanan kedaluwarsa otomatis mengembalikan stok
- E-ticket dengan QR Code (dapat dicetak / disimpan PDF dari browser)
- Proteksi CSRF, escaping output (XSS), query terparameter (SQL Injection), validasi upload gambar
- Pembayaran **simulasi** (belum terhubung payment gateway)

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | admin@tiketin.test | admin123 |
| Customer | user@tiketin.test | user123 |

> Ganti password akun demo sebelum aplikasi dipublikasikan.

## Menjalankan Lokal

1. Import `database/tiketin.sql` ke MySQL.
2. Salin `.env.example` menjadi `.env`, sesuaikan `app.baseURL` dan kredensial database.
3. Pasang dependensi: `composer install` (atau `composer require dompdf/dompdf` pada instalasi baru).
4. Jalankan: `php spark serve` lalu buka http://localhost:8080

Panduan lengkap (instalasi dan deploy) ada di `PANDUAN.md`.
