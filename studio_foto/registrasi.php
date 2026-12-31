<?php
require __DIR__ . '/includes/bootstrap.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $user = trim($_POST['username'] ?? '');
    $mail = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($nama === '' || $user === '' || $mail === '') {
        $err = 'Semua kolom wajib diisi.';
    } elseif (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
        $err = 'Format email tidak valid.';
    } elseif (strlen($pass) < 6) {
        $err = 'Password minimal 6 karakter.';
    } else {
        $s = db()->prepare('SELECT 1 FROM admin WHERE username=?');
        $s->execute([$user]);
        if ($s->fetch()) {
            $err = 'Username sudah terdaftar!';
        } else {
            db()->prepare('INSERT INTO admin(username,password,nama,email) VALUES(?,?,?,?)')
                ->execute([$user, password_hash($pass, PASSWORD_DEFAULT), $nama, $mail]);
            redirect('login.php?reg=1');
        }
    }
}

render('registrasi', ['err' => $err], 'Registrasi Akun', true);
