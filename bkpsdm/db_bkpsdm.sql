-- file: sql/db_bkpsdm.sql
CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(100),
  level ENUM('admin','user') DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- Tabel berita
CREATE TABLE IF NOT EXISTS news (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(255) NOT NULL,
  isi TEXT NOT NULL,
  gambar VARCHAR(255),
  tanggal DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pengumuman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(255) NOT NULL,
  isi TEXT NOT NULL,
  tanggal DATE NOT NULL,
  gambar VARCHAR(255) DEFAULT NULL,
  file VARCHAR(255) DEFAULT NULL
);



CREATE TABLE berita (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(255) NOT NULL,
  isi TEXT NOT NULL,
  gambar VARCHAR(255),
  tanggal DATE DEFAULT CURRENT_DATE
);

DROP TABLE IF EXISTS regulasi;

CREATE TABLE regulasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kategori VARCHAR(100) NOT NULL,
  nomor VARCHAR(50) NOT NULL,
  tahun VARCHAR(10) NOT NULL,
  judul VARCHAR(255) NOT NULL,
  deskripsi TEXT NOT NULL,
  tanggal DATE NOT NULL,
  file VARCHAR(255)
);



DROP TABLE IF EXISTS profil;

CREATE TABLE profil (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    visi TEXT,
    misi TEXT,
    struktur_gambar VARCHAR(255),
    mars_korpri TEXT,
    tanggal_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);



INSERT INTO profil (visi, misi, struktur_gambar, mars_korpri)
VALUES ('', '', '', '');



DELETE FROM admin;

INSERT INTO admin (username, password)
VALUES (
  'admin',
  '$2y$10$eOBy8i3stvew36JX71h0uuc9rnIuYaSydodvQ7djVhQpgEL/hgD32'
);

