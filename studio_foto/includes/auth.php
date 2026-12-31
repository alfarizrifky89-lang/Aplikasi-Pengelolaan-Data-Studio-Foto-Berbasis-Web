<?php
/** Autentikasi sederhana berbasis session. */

function wajibLogin(): void
{
    if (empty($_SESSION['admin'])) {
        redirect('login.php');
    }
}

function sudahLogin(): bool
{
    return !empty($_SESSION['admin']);
}
