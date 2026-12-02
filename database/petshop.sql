-- =====================================================
-- DATABASE PETSHOP & KOMUNITAS HEWAN
-- Import lewat phpMyAdmin (tab Import) atau:
-- mysql -u root < database/petshop.sql
-- =====================================================

DROP DATABASE IF EXISTS petshop;
CREATE DATABASE petshop CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE petshop;

-- -----------------------------------------------------
-- TABEL USERS
-- -----------------------------------------------------
CREATE TABLE users (
    user_id     INT AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100) NOT NULL,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    email       VARCHAR(100) NOT NULL,
    alamat      TEXT         NOT NULL,
    no_hp       VARCHAR(20)  DEFAULT NULL,
    bio         TEXT         DEFAULT NULL,
    foto_profil VARCHAR(255) DEFAULT NULL,
    role        ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- TABEL CATEGORIES
-- -----------------------------------------------------
CREATE TABLE categories (
    category_id    INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori  VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- TABEL PRODUCTS
-- -----------------------------------------------------
CREATE TABLE products (
    product_id   INT AUTO_INCREMENT PRIMARY KEY,
    category_id  INT          NOT NULL,
    nama_produk  VARCHAR(150) NOT NULL,
    deskripsi    TEXT         NOT NULL,
    harga        INT          NOT NULL,
    stok         INT          NOT NULL DEFAULT 0,
    gambar       VARCHAR(255) DEFAULT NULL,
    created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id)
        REFERENCES categories (category_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- TABEL ORDERS
-- -----------------------------------------------------
CREATE TABLE orders (
    order_id       INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NOT NULL,
    product_id     INT NOT NULL,
    jumlah         INT NOT NULL,
    total_harga    INT NOT NULL,
    status         ENUM('menunggu_konfirmasi', 'diproses', 'dikirim', 'selesai', 'dibatalkan')
                   NOT NULL DEFAULT 'menunggu_konfirmasi',
    tanggal_order  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id)
        REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_orders_product FOREIGN KEY (product_id)
        REFERENCES products (product_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- TABEL POSTS (KOMUNITAS)
-- -----------------------------------------------------
CREATE TABLE posts (
    post_id     INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT          NOT NULL,
    judul       VARCHAR(150) NOT NULL,
    isi         TEXT         NOT NULL,
    foto        VARCHAR(255) DEFAULT NULL,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_posts_user FOREIGN KEY (user_id)
        REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------------
-- TABEL COMMENTS (KOMUNITAS)
-- -----------------------------------------------------
CREATE TABLE comments (
    comment_id    INT AUTO_INCREMENT PRIMARY KEY,
    post_id       INT  NOT NULL,
    user_id       INT  NOT NULL,
    isi_komentar  TEXT NOT NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME DEFAULT NULL,
    CONSTRAINT fk_comments_post FOREIGN KEY (post_id)
        REFERENCES posts (post_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_comments_user FOREIGN KEY (user_id)
        REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- DATA AWAL
-- Akun admin  : admin / admin123
-- Akun user   : budi  / user123
-- =====================================================
INSERT INTO users (nama, username, password, email, alamat, role) VALUES
('Administrator', 'admin', '$2y$10$EQq.i8EyczmpTuf8aH2ey.rdguCjvwEbViVgC2v7O8WL00QYCn6wC', 'admin@petshop.test', 'Jl. SWK 104, Yogyakarta', 'admin'),
('Budi Santoso',  'budi',  '$2y$10$u5oRlAWWsFUQPBFN51O5lO3ojcS/pTJEayIt.EFxj9wVrdmpwVOjy', 'budi@petshop.test',  'Jl. Babarsari No. 2, Sleman', 'user');

INSERT INTO categories (nama_kategori) VALUES
('Makanan Kucing'),
('Makanan Anjing'),
('Aksesoris'),
('Kesehatan'),
('Mainan');

INSERT INTO products (category_id, nama_produk, deskripsi, harga, stok, gambar) VALUES
(1, 'Dry Food Kucing Dewasa 1kg', 'Makanan kering untuk kucing dewasa dengan kandungan protein tinggi.', 65000, 40, 'produk_dryfood_kucing.jpg'),
(1, 'Wet Food Kucing Tuna 85g', 'Makanan basah rasa tuna, cocok untuk kucing pemilih.', 9500, 120, 'produk_wetfood_kucing.jpg'),
(2, 'Dry Food Anjing Puppy 1.5kg', 'Makanan anak anjing dengan DHA untuk tumbuh kembang otak.', 98000, 25, 'produk_dryfood_anjing.jpg'),
(3, 'Kalung Kucing Lonceng', 'Kalung nilon dengan lonceng kecil dan pengait aman.', 15000, 60, 'produk_kalung_kucing.jpg'),
(4, 'Vitamin Bulu Hewan 60ml', 'Suplemen omega untuk bulu lebih sehat dan berkilau.', 45000, 30, 'produk_vitamin_bulu.jpg'),
(5, 'Bola Karet Bunyi', 'Mainan bola karet yang berbunyi saat digigit.', 12000, 80, 'produk_bola_karet.jpg');

INSERT INTO posts (user_id, judul, isi, foto) VALUES
(2, 'Kucing saya tidak mau makan', 'Sudah dua hari kucing saya tidak nafsu makan. Ada saran makanan basah yang disukai kucing?', NULL);

INSERT INTO comments (post_id, user_id, isi_komentar) VALUES
(1, 1, 'Coba wet food rasa tuna, biasanya lebih disukai. Kalau lebih dari 3 hari, bawa ke dokter hewan ya.');
