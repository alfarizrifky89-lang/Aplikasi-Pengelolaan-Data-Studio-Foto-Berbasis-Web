<?php
require __DIR__ . '/includes/bootstrap.php';
wajibLogin();

$pdo = db();
$err = '';
$statusValid = ['Belum Lunas', 'Cicilan Dicatat', 'Lunas', 'Invoice Tercetak', 'Dibatalkan'];

// Booking aktif beserta total yang sudah dibayar
function bookingTertagih(): array
{
    return db()->query(
        "SELECT b.id_booking, pl.nama_pelanggan, pk.nama_paket, pk.harga,
                COALESCE((SELECT SUM(jumlah_bayar) FROM pembayaran
                           WHERE id_booking=b.id_booking AND status<>'Dibatalkan'),0) AS dibayar
           FROM booking b
           JOIN pelanggan pl USING(id_pelanggan)
           JOIN paket_foto pk USING(id_paket)
          WHERE b.status<>'Dibatalkan'
          ORDER BY b.id_booking DESC"
    )->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'catat') {
        $id     = (int)($_POST['id_booking'] ?? 0);
        $jumlah = (int)($_POST['jumlah_bayar'] ?? 0);
        $metode = trim($_POST['metode'] ?? '');
        $tgl    = trim($_POST['tanggal_bayar'] ?? '');
        $d      = DateTime::createFromFormat('Y-m-d', $tgl);

        $target = null;
        foreach (bookingTertagih() as $b) {
            if ((int)$b['id_booking'] === $id) {
                $target = $b;
            }
        }

        if (!$id || $jumlah <= 0 || $metode === '' || !$d || $d->format('Y-m-d') !== $tgl) {
            $err = 'Data belum lengkap atau tidak valid!';
        } elseif (!$target) {
            $err = 'Booking tidak ditemukan atau sudah dibatalkan.';
        } elseif ($target['harga'] - $target['dibayar'] <= 0) {
            $err = 'Booking ini sudah lunas.';
        } elseif ($jumlah > $target['harga'] - $target['dibayar']) {
            $err = 'Jumlah melebihi sisa tagihan (' . rp($target['harga'] - $target['dibayar']) . ').';
        } else {
            $pdo->prepare('INSERT INTO pembayaran(id_booking,tanggal_bayar,jumlah_bayar,metode) VALUES(?,?,?,?)')
                ->execute([$id, $tgl, $jumlah, $metode]);

            $total = $target['dibayar'] + $jumlah;
            $c = $pdo->prepare("SELECT COUNT(*) FROM pembayaran WHERE id_booking=? AND status<>'Dibatalkan'");
            $c->execute([$id]);
            $status = $total >= $target['harga'] ? 'Lunas' : ($c->fetchColumn() > 1 ? 'Cicilan Dicatat' : 'Belum Lunas');
            $pdo->prepare("UPDATE pembayaran SET status=? WHERE id_booking=? AND status<>'Dibatalkan'")->execute([$status, $id]);

            flash('ok', "Pembayaran dicatat. Status: $status.");
            redirect('pembayaran.php');
        }
    } elseif ($aksi === 'status') {
        $status = $_POST['status'] ?? '';
        if (in_array($status, $statusValid, true)) {
            $pdo->prepare('UPDATE pembayaran SET status=? WHERE id_pembayaran=?')->execute([$status, (int)($_POST['id'] ?? 0)]);
            flash('ok', 'Status pembayaran diperbarui.');
            redirect('pembayaran.php');
        }
        $err = 'Status tidak valid.';
    }
}

$rows = $pdo->query(
    'SELECT p.*, pl.nama_pelanggan, pk.nama_paket
       FROM pembayaran p
       JOIN booking b USING(id_booking)
       JOIN pelanggan pl USING(id_pelanggan)
       JOIN paket_foto pk USING(id_paket)
      ORDER BY id_pembayaran DESC'
)->fetchAll();

// Hanya booking yang masih punya sisa tagihan yang bisa dipilih
$bk = array_values(array_filter(bookingTertagih(), fn($b) => $b['harga'] - $b['dibayar'] > 0));

render('pembayaran', ['err' => $err, 'bk' => $bk, 'rows' => $rows, 'statusValid' => $statusValid], 'Kelola Pembayaran');
