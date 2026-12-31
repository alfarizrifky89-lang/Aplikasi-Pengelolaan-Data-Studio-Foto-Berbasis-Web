<?php
/** Variabel: $err $ubah $rows $filter $daftarStatus $pelanggan $paket */
$sekarang = null;
if ($ubah) {
    foreach ($rows as $r) { if ((int)$r['id_booking'] === $ubah) { $sekarang = $r; } }
}
?>
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>

<?php if ($ubah): ?>
<form method="post" class="baris">
  <?= csrf_field() ?>
  <input type="hidden" name="aksi" value="ubah">
  <input type="hidden" name="id" value="<?= $ubah ?>">
  <b>Ubah jadwal booking #<?= $ubah ?></b>
  <input type="date" name="tanggal_sesi" value="<?= e($_POST['tanggal_sesi'] ?? ($sekarang['tanggal_sesi'] ?? '')) ?>" required>
  <input type="time" name="jam_sesi" value="<?= e($_POST['jam_sesi'] ?? substr($sekarang['jam_sesi'] ?? '', 0, 5)) ?>" required>
  <button>Simpan jadwal baru</button>
  <a class="btn-abu" href="booking.php">Batal</a>
</form>
<?php else: ?>
<form method="post" class="baris">
  <?= csrf_field() ?>
  <input type="hidden" name="aksi" value="baru">
  <select name="id_pelanggan" required>
    <option value="">- Pelanggan -</option>
    <?php foreach ($pelanggan as $r): ?>
      <option value="<?= $r['id_pelanggan'] ?>"<?= ($_POST['id_pelanggan'] ?? '') == $r['id_pelanggan'] ? ' selected' : '' ?>><?= e($r['nama_pelanggan']) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="id_paket" required>
    <option value="">- Paket -</option>
    <?php foreach ($paket as $r): ?>
      <option value="<?= $r['id_paket'] ?>"<?= ($_POST['id_paket'] ?? '') == $r['id_paket'] ? ' selected' : '' ?>><?= e($r['nama_paket']) ?> (<?= rp($r['harga']) ?>)</option>
    <?php endforeach; ?>
  </select>
  <input type="date" name="tanggal_sesi" value="<?= e($_POST['tanggal_sesi'] ?? '') ?>" required>
  <input type="time" name="jam_sesi" value="<?= e($_POST['jam_sesi'] ?? '') ?>" required>
  <button>Buat booking</button>
</form>
<?php endif; ?>

<form method="get" class="baris">
  <label class="inline">Filter status
    <select name="status">
      <option value="">Semua</option>
      <?php foreach ($daftarStatus as $x): ?>
        <option<?= $filter === $x ? ' selected' : '' ?>><?= $x ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <button>Terapkan</button>
</form>

<div class="tabel-wrap">
<table>
  <tr><th>ID</th><th>Pelanggan</th><th>Paket</th><th>Tanggal</th><th>Jam</th><th>Status</th><th>Aksi</th></tr>
  <?php foreach ($rows as $r): $id = (int)$r['id_booking']; ?>
  <tr>
    <td><?= $id ?></td>
    <td><?= e($r['nama_pelanggan']) ?></td>
    <td><?= e($r['nama_paket']) ?></td>
    <td><?= e($r['tanggal_sesi']) ?></td>
    <td><?= e(substr($r['jam_sesi'], 0, 5)) ?></td>
    <td><?= badge($r['status']) ?></td>
    <td class="aksi">
      <?php if ($r['status'] === 'Menunggu Konfirmasi'): ?>
        <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="aksi" value="konfirmasi"><input type="hidden" name="id" value="<?= $id ?>"><button class="link">Konfirmasi</button></form>
      <?php endif; ?>
      <?php if ($r['status'] === 'Terjadwal'): ?>
        <a href="?ubah=<?= $id ?>">Ubah jadwal</a>
        <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="aksi" value="selesai"><input type="hidden" name="id" value="<?= $id ?>"><button class="link">Selesai</button></form>
      <?php endif; ?>
      <?php if (in_array($r['status'], ['Menunggu Konfirmasi', 'Terjadwal'], true)): ?>
        <form method="post" class="inline" data-confirm="Batalkan booking ini? Pembayaran terkait juga ikut dibatalkan.">
          <?= csrf_field() ?><input type="hidden" name="aksi" value="batal"><input type="hidden" name="id" value="<?= $id ?>"><button class="link bahaya">Batalkan</button>
        </form>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="7" class="kosong">Data tidak ada</td></tr><?php endif; ?>
</table>
</div>
