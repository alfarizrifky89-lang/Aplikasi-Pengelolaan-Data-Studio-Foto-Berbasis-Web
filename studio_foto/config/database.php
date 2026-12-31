<?php
/**
 * Konfigurasi koneksi database (XAMPP: user "root", tanpa password).
 * Ubah nilai di bawah ini bila pengaturan MySQL Anda berbeda.
 */
const DB_HOST = '127.0.0.1';   // gunakan 127.0.0.1 agar stabil di XAMPP Windows
const DB_PORT = 3306;       // ganti jika port MySQL XAMPP Anda bukan 3306 (mis. 3307)
const DB_NAME = 'studio_foto';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $ex) {
            http_response_code(500);
            echo '<h3>Koneksi database gagal</h3>'
               . '<p>Pastikan MySQL di XAMPP sudah <b>Start</b> dan database <b>studio_foto</b> sudah di-import '
               . '(lihat README.md).</p><p><small>' . htmlspecialchars($ex->getMessage()) . '</small></p>';
            exit;
        }
    }
    return $pdo;
}
