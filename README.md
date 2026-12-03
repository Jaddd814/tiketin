# TIKETIN - Landing Page

Landing page aplikasi pemesanan tiket online berbasis **CodeIgniter 4**, **Bootstrap 5**, dan font **Inter**.

## Tampilan Landing Page

<img width="1208" height="5736" alt="TIKETIN" src="https://github.com/user-attachments/assets/9e073207-6164-4418-a120-7e99c21ed2db" />

## Fitur

- Navbar dan footer
- Hero dengan kotak pencarian acara
- Kategori acara
- Event Populer dan Event Terbaru
- Cara memesan tiket
- Ajakan untuk penyelenggara (CTA)

## Kebutuhan

- PHP 8.2+
- Laragon / XAMPP (Apache)
- CodeIgniter 4 (Appstarter)
- Koneksi internet (Bootstrap, ikon, dan font dimuat dari CDN)

## Instalasi

1. Letakkan project CI4 di `C:\laragon\www\tiketin`.
2. Salin file `env` menjadi `.env`, lalu atur:
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost/tiketin/public/'
   ```
3. Start Apache di Laragon.
4. Buka `http://localhost/tiketin/public/`.

## Struktur File

```
app/
├── Config/Routes.php
├── Controllers/HomeController.php
└── Views/
    ├── layouts/main.php
    ├── home/index.php
    └── partials/event_card.php
public/assets/css/style.css
```

## Catatan

- Link Masuk, Daftar, Acara, dan Pesan akan 404 karena halamannya belum dibuat.
- Saat deploy ke server, ubah `CI_ENVIRONMENT` menjadi `production`.

## Langkah Selanjutnya

1. Login dan Register
2. Daftar Acara dan Detail Acara
3. Ganti data dummy dengan `EventModel`
