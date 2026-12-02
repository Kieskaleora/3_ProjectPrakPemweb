-- =====================================================
-- UPDATE DATABASE (untuk database petshop yang SUDAH ada)
-- Jalankan sekali lewat phpMyAdmin (tab SQL) agar data lama tidak hilang.
-- Jika import ulang petshop.sql, file ini tidak perlu dijalankan.
-- =====================================================
USE petshop;

-- Profil lengkap user
ALTER TABLE users
    ADD COLUMN no_hp       VARCHAR(20)  DEFAULT NULL AFTER alamat,
    ADD COLUMN bio         TEXT         DEFAULT NULL AFTER no_hp,
    ADD COLUMN foto_profil VARCHAR(255) DEFAULT NULL AFTER bio;

-- Penanda komentar yang sudah diedit
ALTER TABLE comments
    ADD COLUMN updated_at DATETIME DEFAULT NULL AFTER created_at;

-- Gambar produk bawaan (file ada di folder uploads/)
UPDATE products SET gambar = 'produk_dryfood_kucing.jpg' WHERE product_id = 1 AND gambar IS NULL;
UPDATE products SET gambar = 'produk_wetfood_kucing.jpg' WHERE product_id = 2 AND gambar IS NULL;
UPDATE products SET gambar = 'produk_dryfood_anjing.jpg' WHERE product_id = 3 AND gambar IS NULL;
UPDATE products SET gambar = 'produk_kalung_kucing.jpg'  WHERE product_id = 4 AND gambar IS NULL;
UPDATE products SET gambar = 'produk_vitamin_bulu.jpg'   WHERE product_id = 5 AND gambar IS NULL;
UPDATE products SET gambar = 'produk_bola_karet.jpg'     WHERE product_id = 6 AND gambar IS NULL;
