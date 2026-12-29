CREATE DATABASE IF NOT EXISTS abi_zen_store;
USE abi_zen_store;

CREATE TABLE IF NOT EXISTS produk (
  id INT(11) NOT NULL AUTO_INCREMENT,
  kode_produk CHAR(9) NOT NULL,
  nama_produk VARCHAR(200) NOT NULL,
  kategori VARCHAR(100) NOT NULL,
  harga INT(11) NOT NULL,
  stok INT(11) NOT NULL DEFAULT 0,
  deskripsi TEXT NOT NULL,
  gambar VARCHAR(100) NOT NULL DEFAULT 'nophoto.jpg',
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS user (
  id INT(11) NOT NULL AUTO_INCREMENT,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO produk (kode_produk, nama_produk, kategori, harga, stok, deskripsi, gambar) VALUES
('AZS000001', 'Kemeja Linen Abi Zen', 'Pakaian', 145000, 20, 'Kemeja linen adem dan nyaman untuk aktivitas harian.', 'nophoto.jpg'),
('AZS000002', 'Tas Ransel Kanvas', 'Aksesoris', 195000, 15, 'Ransel kanvas kuat dengan kompartemen laptop 14 inci.', 'nophoto.jpg');
