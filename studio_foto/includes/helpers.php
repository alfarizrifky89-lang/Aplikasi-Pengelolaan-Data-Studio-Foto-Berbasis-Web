<?php
/** Fungsi bantu umum (escape, format, redirect, flash, CSRF, render). */

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function rp($n): string
{
    return 'Rp ' . number_format((int)$n, 0, ',', '.');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/* ---------- Pesan sekali tampil (flash) ---------- */
function flash(string $type, string $msg): void
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function flash_get(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $ok = isset($_POST['_csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['_csrf']);
    if (!$ok) {
        http_response_code(419);
        exit('Sesi formulir kedaluwarsa. Silakan <a href="javascript:history.back()">kembali</a> lalu muat ulang halaman.');
    }
}

/* ---------- Lencana status ---------- */
function badge(string $status): string
{
    $kelas = [
        'Menunggu Konfirmasi' => 'warn',
        'Belum Lunas'         => 'warn',
        'Terjadwal'           => 'info',
        'Cicilan Dicatat'     => 'info',
        'Selesai'             => 'done',
        'Lunas'               => 'done',
        'Invoice Tercetak'    => 'done',
        'Dibatalkan'          => 'bad',
    ][$status] ?? 'info';
    return '<span class="badge ' . $kelas . '">' . e($status) . '</span>';
}

/* ---------- Tampilan: header + isi + footer ---------- */
function render(string $view, array $data = [], string $judul = '', bool $publik = false): void
{
    if (!$publik) {
        wajibLogin();
    }
    $cur   = basename($_SERVER['PHP_SELF']);
    $flash = flash_get();
    extract($data, EXTR_SKIP);
    require __DIR__ . '/../views/layouts/header.php';
    require __DIR__ . '/../views/' . $view . '.php';
    require __DIR__ . '/../views/layouts/footer.php';
}
