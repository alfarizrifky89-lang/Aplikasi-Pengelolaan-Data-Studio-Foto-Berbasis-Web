<?php if ($baru): ?><p class="ok">Registrasi berhasil, silakan masuk.</p><?php endif; ?>
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>
<form method="post" class="stack">
  <?= csrf_field() ?>
  <label>Username <input name="username" autocomplete="username" required autofocus></label>
  <label>Password <input name="password" type="password" autocomplete="current-password" required></label>
  <button>Masuk</button>
</form>
<p class="catatan">Belum punya akun? <a href="registrasi.php">Daftar di sini</a></p>
