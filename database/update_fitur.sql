USE petshop;

ALTER TABLE users
    ADD COLUMN no_hp       VARCHAR(20)  DEFAULT NULL AFTER alamat,
    ADD COLUMN bio         TEXT         DEFAULT NULL AFTER no_hp,
    ADD COLUMN foto_profil VARCHAR(255) DEFAULT NULL AFTER bio;

ALTER TABLE comments
    ADD COLUMN updated_at DATETIME DEFAULT NULL AFTER created_at;

UPDATE products SET gambar = 'produk_dryfood_kucing.jpg' WHERE product_id = 1 AND gambar IS NULL;
UPDATE products SET gambar = 'produk_wetfood_kucing.jpg' WHERE product_id = 2 AND gambar IS NULL;
UPDATE products SET gambar = 'produk_dryfood_anjing.jpg' WHERE product_id = 3 AND gambar IS NULL;
UPDATE products SET gambar = 'produk_kalung_kucing.jpg'  WHERE product_id = 4 AND gambar IS NULL;
UPDATE products SET gambar = 'produk_vitamin_bulu.jpg'   WHERE product_id = 5 AND gambar IS NULL;
UPDATE products SET gambar = 'produk_bola_karet.jpg'     WHERE product_id = 6 AND gambar IS NULL;
