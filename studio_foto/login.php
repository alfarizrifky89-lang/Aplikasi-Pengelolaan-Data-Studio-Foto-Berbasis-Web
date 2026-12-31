<?php
require __DIR__ . '/includes/bootstrap.php';

if (sudahLogin()) {
    redirect('dashboard.php');
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = db()->prepare('SELECT * FROM admin WHERE username=?');
    $s->execute([trim($_POST['username'] ?? '')]);
    $a = $s->fetch();

    if ($a && password_verify($_POST['password'] ?? '', $a['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = ['id' => $a['id_admin'], 'username' => $a['username'], 'nama' => $a['nama']];
        redirect('dashboard.php');
    }
    $err = 'Username atau password salah!';
}

render('login', ['err' => $err, 'baru' => isset($_GET['reg'])], 'Masuk', true);
