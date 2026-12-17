-- TIKETIN - database (MySQL 8 / MariaDB)
-- Cara pakai: import file ini lewat phpMyAdmin / HeidiSQL (Laragon).
CREATE DATABASE IF NOT EXISTS tiketin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tiketin;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS event_categories;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20) NULL,
  role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME NULL,
  updated_at DATETIME NULL
) ENGINE=InnoDB;

CREATE TABLE event_categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(80) NOT NULL,
  icon VARCHAR(50) NOT NULL DEFAULT 'bi-calendar-event',
  created_at DATETIME NULL,
  updated_at DATETIME NULL
) ENGINE=InnoDB;

CREATE TABLE events (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  event_name VARCHAR(150) NOT NULL,
  slug VARCHAR(180) NOT NULL UNIQUE,
  description TEXT NULL,
  poster VARCHAR(255) NULL,
  event_date DATE NOT NULL,
  start_time TIME NOT NULL,
  venue VARCHAR(150) NOT NULL,
  price INT UNSIGNED NOT NULL DEFAULT 0,
  quota INT UNSIGNED NOT NULL,
  sold INT UNSIGNED NOT NULL DEFAULT 0,
  max_per_order TINYINT UNSIGNED NOT NULL DEFAULT 5,
  status ENUM('draft','published') NOT NULL DEFAULT 'draft',
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  deleted_at DATETIME NULL,
  INDEX idx_status_date (status, event_date),
  CONSTRAINT fk_event_cat FOREIGN KEY (category_id) REFERENCES event_categories(id)
) ENGINE=InnoDB;

CREATE TABLE bookings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_code VARCHAR(20) NOT NULL UNIQUE,
  user_id INT UNSIGNED NOT NULL,
  event_id INT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  unit_price INT UNSIGNED NOT NULL,
  total_amount INT UNSIGNED NOT NULL,
  status ENUM('pending','paid','expired','cancelled') NOT NULL DEFAULT 'pending',
  payment_method VARCHAR(30) NULL,
  ticket_code VARCHAR(20) NULL UNIQUE,
  paid_at DATETIME NULL,
  created_at DATETIME NULL,
  updated_at DATETIME NULL,
  INDEX idx_user (user_id),
  INDEX idx_event_status (event_id, status),
  CONSTRAINT fk_book_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_book_event FOREIGN KEY (event_id) REFERENCES events(id)
) ENGINE=InnoDB;

-- ===== DATA AWAL =====
-- Akun demo: admin@tiketin.test / admin123  |  user@tiketin.test / user123
INSERT INTO users (name, email, password, phone, role, status, created_at, updated_at) VALUES
('Administrator', 'admin@tiketin.test', '$2y$10$Kmuy.K/jVepDqdXHq6oZpefuGEn/agXReyy.igTbZhNcR82w5IXje', '081234567890', 'admin', 'active', NOW(), NOW()),
('Budi Pelanggan', 'user@tiketin.test', '$2y$10$rkfV1zTpoHj4h/w3.uv7ZOgkbEicwHOshM45emfiZaiqd/wXlYZty', '081298765432', 'customer', 'active', NOW(), NOW());

INSERT INTO event_categories (category_name, icon, created_at, updated_at) VALUES
('Seminar & Workshop', 'bi-mortarboard', NOW(), NOW()),
('Konser & Pertunjukan', 'bi-music-note-beamed', NOW(), NOW()),
('Pendidikan', 'bi-book', NOW(), NOW()),
('Festival & Pameran', 'bi-balloon', NOW(), NOW()),
('Komunitas', 'bi-people', NOW(), NOW());

INSERT INTO events (category_id, event_name, slug, description, event_date, start_time, venue, price, quota, max_per_order, status, created_at, updated_at) VALUES
(1, 'Tech Summit Surabaya 2027', 'tech-summit-surabaya-2027', 'Konferensi teknologi terbesar di Surabaya dengan pembicara dari startup dan perusahaan teknologi nasional. Sesi keynote, panel diskusi, dan networking.', '2027-01-15', '09:00', 'Grand City Convention Hall, Surabaya', 150000, 200, 5, 'published', NOW(), NOW()),
(2, 'Malam Musik Nusantara', 'malam-musik-nusantara', 'Pertunjukan musik yang menampilkan musisi tradisional dan modern dalam satu panggung.', '2027-01-30', '19:00', 'Dyandra Convention Center', 250000, 500, 6, 'published', NOW(), NOW()),
(4, 'Festival Kuliner & Budaya', 'festival-kuliner-budaya', 'Festival kuliner khas Nusantara, pertunjukan budaya, dan bazar UMKM.', '2027-02-06', '10:00', 'Taman Bungkul, Surabaya', 35000, 800, 10, 'published', NOW(), NOW()),
(1, 'Workshop UI/UX untuk Pemula', 'workshop-ui-ux-pemula', 'Belajar dasar desain antarmuka dan pengalaman pengguna langsung dari praktisi.', '2027-02-20', '13:00', 'Co-Working Space Gubeng', 100000, 40, 3, 'published', NOW(), NOW()),
(3, 'Seminar Beasiswa Luar Negeri', 'seminar-beasiswa-luar-negeri', 'Tips dan strategi mendapatkan beasiswa kuliah di luar negeri bersama alumni penerima beasiswa.', '2027-02-27', '09:30', 'Aula Universitas, Surabaya', 0, 300, 5, 'published', NOW(), NOW()),
(5, 'Komunitas Fotografi Meetup', 'komunitas-fotografi-meetup', 'Hunting foto bersama dan berbagi teknik fotografi di kawasan Kota Lama.', '2027-03-08', '07:00', 'Kota Lama, Surabaya', 50000, 100, 4, 'published', NOW(), NOW());

-- Contoh transaksi (untuk grafik dashboard)
INSERT INTO bookings (booking_code, user_id, event_id, quantity, unit_price, total_amount, status, payment_method, ticket_code, paid_at, created_at, updated_at) VALUES
('TKT-DEMO-0001', 2, 1, 2, 150000, 305000, 'paid', 'QRIS', 'TK-A1B2C3D4', DATE_SUB(NOW(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 5 DAY), NOW()),
('TKT-DEMO-0002', 2, 2, 1, 250000, 255000, 'paid', 'Virtual Account', 'TK-E5F6A7B8', DATE_SUB(NOW(), INTERVAL 4 DAY), DATE_SUB(NOW(), INTERVAL 4 DAY), NOW()),
('TKT-DEMO-0003', 2, 3, 4, 35000, 145000, 'paid', 'E-Wallet', 'TK-C9D0E1F2', DATE_SUB(NOW(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 2 DAY), NOW()),
('TKT-DEMO-0004', 2, 4, 1, 100000, 105000, 'paid', 'QRIS', 'TK-13A4B5C6', DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY), NOW()),
('TKT-DEMO-0005', 2, 6, 2, 50000, 105000, 'cancelled', NULL, NULL, NULL, DATE_SUB(NOW(), INTERVAL 3 DAY), NOW());

-- Samakan stok terjual dengan transaksi (pending + paid)
UPDATE events e SET sold = COALESCE((SELECT SUM(quantity) FROM bookings b WHERE b.event_id = e.id AND b.status IN ('pending','paid')), 0);
