<?php
require __DIR__ . '/includes/bootstrap.php';
wajibLogin();

$pdo = db();
$hitung = fn(string $sql) => $pdo->query($sql)->fetchColumn();

$kartu = [
    'Paket Foto'    => $hitung('SELECT COUNT(*) FROM paket_foto'),
    'Pelanggan'     => $hitung('SELECT COUNT(*) FROM pelanggan'),
    'Booking Aktif' => $hitung("SELECT COUNT(*) FROM booking WHERE status IN('Menunggu Konfirmasi','Terjadwal')"),
    'Pendapatan'    => rp($hitung("SELECT COALESCE(SUM(jumlah_bayar),0) FROM pembayaran WHERE status<>'Dibatalkan'")),
];

$mendatang = $pdo->query(
    "SELECT b.tanggal_sesi, b.jam_sesi, b.status, pl.nama_pelanggan, pk.nama_paket
       FROM booking b
       JOIN pelanggan pl USING(id_pelanggan)
       JOIN paket_foto pk USING(id_paket)
      WHERE b.status IN('Menunggu Konfirmasi','Terjadwal') AND b.tanggal_sesi >= CURDATE()
      ORDER BY b.tanggal_sesi, b.jam_sesi LIMIT 5"
)->fetchAll();

render('dashboard', ['kartu' => $kartu, 'mendatang' => $mendatang], 'Dashboard');
