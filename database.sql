CREATE DATABASE IF NOT EXISTS db_berita;
USE db_berita;
CREATE TABLE IF NOT EXISTS berita (
  id_berita INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  isi TEXT NOT NULL,
  penulis VARCHAR(100) NOT NULL,
  tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO berita (judul, isi, penulis) VALUES
('Selamat Datang di Portal Berita', 'Ini adalah berita pertama.\nAplikasi dibuat dengan PHP dan MySQL.', 'Admin'),
('Belajar PHP dan MySQL Itu Menyenangkan', 'PHP dan MySQL adalah kombinasi populer untuk membuat aplikasi web dinamis.', 'Admin');
