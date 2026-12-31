<?php
require __DIR__ . '/includes/bootstrap.php';
wajibLogin();

$pdo = db();
$err = '';
$ubah = (int)($_GET['ubah'] ?? 0);   // id booking yang sedang dijadwal ulang

function statusBooking(int $id): ?string
{
    $s = db()->prepare('SELECT status FROM booking WHERE id_booking=?');
    $s->execute([$id]);
    $v = $s->fetchColumn();
    return $v === false ? null : $v;
}

function bentrok(string $tgl, string $jam, int $abaikan = 0): bool
{
    $s = db()->prepare("SELECT 1 FROM booking WHERE tanggal_sesi=? AND jam_sesi=? AND status<>'Dibatalkan' AND id_booking<>?");
    $s->execute([$tgl, $jam, $abaikan]);
    return (bool)$s->fetch();
}

function tanggalValid(string $t): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $t);
    return $d && $d->format('Y-m-d') === $t;
}

function jamValid(string $j): bool
{
    return (bool)preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $j);
}

// Transisi status sesuai State Machine: aksi => [status asal yang diizinkan, status tujuan]
$transisi = [
    'konfirmasi' => [['Menunggu Konfirmasi'], 'Terjadwal'],
    'selesai'    => [['Terjadwal'], 'Selesai'],
    'batal'      => [['Menunggu Konfirmasi', 'Terjadwal'], 'Dibatalkan'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if (isset($transisi[$aksi])) {
        // ---- Ubah status booking ----
        $id = (int)($_POST['id'] ?? 0);
        [$dari, $ke] = $transisi[$aksi];
        if (in_array(statusBooking($id), $dari, true)) {
            $pdo->prepare('UPDATE booking SET status=? WHERE id_booking=?')->execute([$ke, $id]);
            if ($ke === 'Dibatalkan') {
                $pdo->prepare("UPDATE pembayaran SET status='Dibatalkan' WHERE id_booking=?")->execute([$id]);
            }
            flash('ok', "Status booking #$id sekarang: $ke.");
            redirect('booking.php');
        }
        $err = 'Perubahan status tidak diizinkan dari status saat ini.';
    } else {
        // ---- Booking baru / jadwal ulang ----
        $tgl = trim($_POST['tanggal_sesi'] ?? '');
        $jam = trim($_POST['jam_sesi'] ?? '');
        if ($tgl === '' || $jam === '') {
            $err = 'Data belum lengkap!';
        } elseif (!tanggalValid($tgl) || !jamValid($jam)) {
            $err = 'Format tanggal atau jam tidak valid.';
        } else {
            if (strlen($jam) === 5) {
                $jam .= ':00';
            }
            if ($aksi === 'ubah') {
                $ubah = (int)($_POST['id'] ?? 0);
                if (statusBooking($ubah) !== 'Terjadwal') {
                    $err = 'Hanya booking berstatus Terjadwal yang dapat dijadwal ulang.';
                } elseif (bentrok($tgl, $jam, $ubah)) {
                    $err = 'Jadwal bentrok! Sudah ada sesi pada tanggal dan jam tersebut.';
                } else {
                    $pdo->prepare('UPDATE booking SET tanggal_sesi=?, jam_sesi=? WHERE id_booking=?')->execute([$tgl, $jam, $ubah]);
                    flash('ok', 'Jadwal booking berhasil diubah.');
                    redirect('booking.php');
                }
            } else {
                $pel = (int)($_POST['id_pelanggan'] ?? 0);
                $pak = (int)($_POST['id_paket'] ?? 0);
                if (!$pel || !$pak) {
                    $err = 'Pilih pelanggan dan paket terlebih dahulu.';
                } elseif (bentrok($tgl, $jam)) {
                    $err = 'Jadwal bentrok! Sudah ada sesi pada tanggal dan jam tersebut.';
                } else {
                    $pdo->prepare('INSERT INTO booking(id_pelanggan,id_paket,tanggal_sesi,jam_sesi) VALUES(?,?,?,?)')
                        ->execute([$pel, $pak, $tgl, $jam]);
                    flash('ok', 'Booking berhasil dibuat (menunggu konfirmasi).');
                    redirect('booking.php');
                }
            }
        }
    }
}

// Data untuk tampilan
$filter = $_GET['status'] ?? '';
$daftarStatus = ['Menunggu Konfirmasi', 'Terjadwal', 'Selesai', 'Dibatalkan'];
if (!in_array($filter, $daftarStatus, true)) {
    $filter = '';
}
$s = $pdo->prepare(
    'SELECT b.*, pl.nama_pelanggan, pk.nama_paket
       FROM booking b
       JOIN pelanggan pl USING(id_pelanggan)
       JOIN paket_foto pk USING(id_paket)'
    . ($filter ? ' WHERE b.status=?' : '') . ' ORDER BY tanggal_sesi DESC, jam_sesi'
);
$s->execute($filter ? [$filter] : []);
$rows = $s->fetchAll();

render('booking', [
    'err' => $err,
    'ubah' => $ubah,
    'rows' => $rows,
    'filter' => $filter,
    'daftarStatus' => $daftarStatus,
    'pelanggan' => $pdo->query('SELECT * FROM pelanggan ORDER BY nama_pelanggan')->fetchAll(),
    'paket' => $pdo->query('SELECT * FROM paket_foto ORDER BY nama_paket')->fetchAll(),
], 'Kelola Jadwal Booking');
