<?php
require __DIR__ . '/includes/bootstrap.php';
wajibLogin();

$pdo = db();
$err = '';

$periode = [
    'Hari ini'    => 'DATE(p.tanggal_bayar)=CURDATE()',
    'Minggu ini'  => 'YEARWEEK(p.tanggal_bayar,1)=YEARWEEK(CURDATE(),1)',
    'Bulan ini'   => 'YEAR(p.tanggal_bayar)=YEAR(CURDATE()) AND MONTH(p.tanggal_bayar)=MONTH(CURDATE())',
    'Tahun ini'   => 'YEAR(p.tanggal_bayar)=YEAR(CURDATE())',
];

function dataLaporan(string $kondisi): array
{
    return db()->query(
        "SELECT p.*, pl.nama_pelanggan, pk.nama_paket
           FROM pembayaran p
           JOIN booking b USING(id_booking)
           JOIN pelanggan pl USING(id_pelanggan)
           JOIN paket_foto pk USING(id_paket)
          WHERE p.status<>'Dibatalkan' AND $kondisi
          ORDER BY p.tanggal_bayar"
    )->fetchAll();
}

// Buat laporan baru (kondisi SQL hanya diambil dari daftar tetap di atas)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($periode[$_POST['periode'] ?? ''])) {
    $p = $_POST['periode'];
    if (!dataLaporan($periode[$p])) {
        $err = "Belum ada pembayaran pada periode \"$p\".";
    } else {
        $pdo->prepare("INSERT INTO laporan(periode,tipe_laporan,tanggal_dibuat) VALUES(?,?,CURDATE())")
            ->execute([$p, 'Laporan Penjualan']);
        redirect('laporan.php?lihat=' . $pdo->lastInsertId());
    }
}

// Laporan yang sedang dilihat
$lap = null;
$detail = [];
if (isset($_GET['lihat'])) {
    $s = $pdo->prepare('SELECT * FROM laporan WHERE id_laporan=?');
    $s->execute([(int)$_GET['lihat']]);
    $lap = $s->fetch() ?: null;
    if ($lap && isset($periode[$lap['periode']])) {
        $detail = dataLaporan($periode[$lap['periode']]);
    }
}

// Daftar laporan + pencarian
$q = trim($_GET['q'] ?? '');
$s = $pdo->prepare('SELECT * FROM laporan WHERE periode LIKE ? OR tipe_laporan LIKE ? OR tanggal_dibuat LIKE ? ORDER BY id_laporan DESC');
$s->execute(["%$q%", "%$q%", "%$q%"]);

render('laporan', [
    'err' => $err, 'periode' => array_keys($periode), 'lap' => $lap, 'detail' => $detail,
    'q' => $q, 'rows' => $s->fetchAll(),
], 'Kelola Laporan Penjualan');
