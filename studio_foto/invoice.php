<?php
require __DIR__ . '/includes/bootstrap.php';
wajibLogin();

$pdo = db();
$s = $pdo->prepare(
    'SELECT p.*, pl.nama_pelanggan, pl.alamat, pk.nama_paket, pk.harga, b.tanggal_sesi
       FROM pembayaran p
       JOIN booking b USING(id_booking)
       JOIN pelanggan pl USING(id_pelanggan)
       JOIN paket_foto pk USING(id_paket)
      WHERE id_pembayaran=?'
);
$s->execute([(int)($_GET['id'] ?? 0)]);
$r = $s->fetch();

if (!$r) {
    flash('err', 'Data pembayaran tidak ditemukan.');
    redirect('pembayaran.php');
}

$q = $pdo->prepare("SELECT COALESCE(SUM(jumlah_bayar),0) FROM pembayaran WHERE id_booking=? AND status<>'Dibatalkan'");
$q->execute([$r['id_booking']]);
$dibayar = (int)$q->fetchColumn();

// Status berubah menjadi "Invoice Tercetak" setelah invoice yang lunas dibuka
// (semua cicilan pada booking yang sama ikut diperbarui, konsisten dengan pembayaran.php)
if ($r['status'] === 'Lunas') {
    $pdo->prepare("UPDATE pembayaran SET status='Invoice Tercetak' WHERE id_booking=? AND status<>'Dibatalkan'")
        ->execute([$r['id_booking']]);
}

render('invoice', [
    'r' => $r,
    'dibayar' => $dibayar,
    'sisa' => max(0, $r['harga'] - $dibayar),
    'noInvoice' => 'INV-' . str_pad((string)$r['id_pembayaran'], 4, '0', STR_PAD_LEFT),
], 'Invoice');
