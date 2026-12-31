<?php
require __DIR__ . '/includes/bootstrap.php';
wajibLogin();

crud([
    'tabel' => 'pelanggan',
    'pk'    => 'id_pelanggan',
    'judul' => 'Kelola Data Pelanggan',
    'hapus' => 'Hapus pelanggan ini? Booking dan pembayaran terkait juga ikut terhapus.',
    'field' => [
        'nama_pelanggan' => ['label' => 'Nama', 'type' => 'text'],
        'alamat'         => ['label' => 'Alamat', 'type' => 'text'],
        'no_telepon'     => ['label' => 'No. Telepon', 'type' => 'text'],
        'email'          => ['label' => 'Email', 'type' => 'email'],
    ],
]);
