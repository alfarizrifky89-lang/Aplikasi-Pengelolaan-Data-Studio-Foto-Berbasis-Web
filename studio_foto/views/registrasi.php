<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>
<form method="post" class="stack">
  <?= csrf_field() ?>
  <label>Nama lengkap <input name="nama" value="<?= e($_POST['nama'] ?? '') ?>" required></label>
  <label>Username <input name="username" value="<?= e($_POST['username'] ?? '') ?>" required></label>
  <label>Email <input name="email" type="email" value="<?= e($_POST['email'] ?? '') ?>" required></label>
  <label>Password (minimal 6 karakter) <input name="password" type="password" minlength="6" required></label>
  <button>Daftar</button>
</form>
<p class="catatan">Sudah punya akun? <a href="login.php">Masuk</a></p>
