<?php
require __DIR__ . '/includes/bootstrap.php';
wajibLogin();

crud([
    'tabel' => 'paket_foto',
    'pk'    => 'id_paket',
    'judul' => 'Kelola Paket Foto',
    'hapus' => 'Hapus paket ini? Booking dan pembayaran terkait juga ikut terhapus.',
    'field' => [
        'nama_paket' => ['label' => 'Nama Paket', 'type' => 'text'],
        'harga'      => ['label' => 'Harga (Rp)', 'type' => 'number'],
        'durasi'     => ['label' => 'Durasi (mis. 2 jam)', 'type' => 'text'],
        'deskripsi'  => ['label' => 'Deskripsi', 'type' => 'text'],
    ],
    'format' => ['harga' => 'rp'],
]);
