<?php
/** Dimuat paling awal oleh setiap halaman: session, koneksi, fungsi bantu, CSRF. */
session_start();

require __DIR__ . '/../config/database.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/crud.php';

// Setiap permintaan POST wajib membawa token CSRF yang valid.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
}
