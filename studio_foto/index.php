<?php
require __DIR__ . '/includes/bootstrap.php';
redirect(sudahLogin() ? 'dashboard.php' : 'login.php');
