-- ============================================================
-- Database: studio_foto  (struktur sama dengan versi NetBeans)
-- Aman di-import berulang kali (tidak menghapus data yang ada).
-- Akun bawaan: username = admin | password = admin123
-- ============================================================
CREATE DATABASE IF NOT EXISTS studio_foto CHARACTER SET utf8mb4;
USE studio_foto;

CREATE TABLE IF NOT EXISTS admin(
  id_admin INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS paket_foto(
  id_paket INT AUTO_INCREMENT PRIMARY KEY,
  nama_paket VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  durasi VARCHAR(30) NOT NULL,
  deskripsi TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS pelanggan(
  id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
  nama_pelanggan VARCHAR(100) NOT NULL,
  alamat VARCHAR(200) NOT NULL,
  no_telepon VARCHAR(20) NOT NULL,
  email VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS booking(
  id_booking INT AUTO_INCREMENT PRIMARY KEY,
  id_pelanggan INT NOT NULL,
  id_paket INT NOT NULL,
  tanggal_sesi DATE NOT NULL,
  jam_sesi TIME NOT NULL,
  status ENUM('Menunggu Konfirmasi','Terjadwal','Selesai','Dibatalkan') DEFAULT 'Menunggu Konfirmasi',
  FOREIGN KEY(id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON DELETE CASCADE,
  FOREIGN KEY(id_paket) REFERENCES paket_foto(id_paket) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS pembayaran(
  id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
  id_booking INT NOT NULL,
  tanggal_bayar DATE NOT NULL,
  jumlah_bayar INT NOT NULL,
  metode VARCHAR(30) NOT NULL,
  status ENUM('Belum Lunas','Cicilan Dicatat','Lunas','Invoice Tercetak','Dibatalkan') DEFAULT 'Belum Lunas',
  FOREIGN KEY(id_booking) REFERENCES booking(id_booking) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS laporan(
  id_laporan INT AUTO_INCREMENT PRIMARY KEY,
  periode VARCHAR(30) NOT NULL,
  tipe_laporan VARCHAR(50) NOT NULL,
  tanggal_dibuat DATE NOT NULL
);

-- Akun admin bawaan (diabaikan jika username 'admin' sudah ada)
INSERT IGNORE INTO admin(username,password,nama,email)
VALUES('admin','$2y$10$diXRiJFKcJKdqLKB39S8ue3Cu4uCPLZW41kmW5/WHQUWRtq1UNF4e','Administrator','admin@studiofoto.test');

-- Data contoh (hanya diisi jika tabel masih kosong)
INSERT INTO paket_foto(nama_paket,harga,durasi,deskripsi)
SELECT * FROM (
  SELECT 'Paket Wisuda' a,750000 b,'2 jam' c,'20 foto edit' d
  UNION ALL SELECT 'Paket Keluarga',1200000,'3 jam','30 foto edit + 1 cetak 10R'
  UNION ALL SELECT 'Paket Prewedding',3500000,'6 jam','50 foto edit + album')
 t WHERE NOT EXISTS(SELECT 1 FROM paket_foto);

INSERT INTO pelanggan(nama_pelanggan,alamat,no_telepon,email)
SELECT * FROM (
  SELECT 'Rina Putri' a,'Depok' b,'0812-1111-0001' c,'rina@email.com' d
  UNION ALL SELECT 'Budi Santoso','Jakarta Selatan','0812-1111-0002','budi@email.com')
 t WHERE NOT EXISTS(SELECT 1 FROM pelanggan);
