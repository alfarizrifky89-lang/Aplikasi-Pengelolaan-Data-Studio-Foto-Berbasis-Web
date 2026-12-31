<p>Selamat datang, <?= e($_SESSION['admin']['nama']) ?>.</p>
<div class="ringkasan">
  <?php foreach ($kartu as $label => $nilai): ?>
    <div class="box"><span><?= e($label) ?></span><b><?= e($nilai) ?></b></div>
  <?php endforeach; ?>
</div>

<h3>Sesi foto mendatang</h3>
<div class="tabel-wrap">
<table>
  <tr><th>Tanggal</th><th>Jam</th><th>Pelanggan</th><th>Paket</th><th>Status</th></tr>
  <?php foreach ($mendatang as $r): ?>
  <tr>
    <td><?= e($r['tanggal_sesi']) ?></td>
    <td><?= e(substr($r['jam_sesi'], 0, 5)) ?></td>
    <td><?= e($r['nama_pelanggan']) ?></td>
    <td><?= e($r['nama_paket']) ?></td>
    <td><?= badge($r['status']) ?></td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$mendatang): ?><tr><td colspan="5" class="kosong">Belum ada sesi mendatang. <a href="booking.php">Buat booking</a></td></tr><?php endif; ?>
</table>
</div>
