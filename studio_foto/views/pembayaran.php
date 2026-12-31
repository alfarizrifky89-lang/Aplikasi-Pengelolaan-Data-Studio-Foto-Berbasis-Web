<?php /** Variabel: $err $bk $rows $statusValid */ ?>
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>

<?php if ($bk): ?>
<form method="post" class="baris">
  <?= csrf_field() ?>
  <input type="hidden" name="aksi" value="catat">
  <select name="id_booking" required>
    <option value="">- Booking -</option>
    <?php foreach ($bk as $r): ?>
      <option value="<?= $r['id_booking'] ?>"<?= ($_POST['id_booking'] ?? '') == $r['id_booking'] ? ' selected' : '' ?>>
        #<?= $r['id_booking'] ?> <?= e($r['nama_pelanggan']) ?> - <?= e($r['nama_paket']) ?> (sisa <?= rp($r['harga'] - $r['dibayar']) ?>)
      </option>
    <?php endforeach; ?>
  </select>
  <input type="number" name="jumlah_bayar" min="1" placeholder="Jumlah (Rp)" value="<?= e($_POST['jumlah_bayar'] ?? '') ?>" required>
  <select name="metode"><option>Transfer</option><option>Tunai</option><option>QRIS</option></select>
  <input type="date" name="tanggal_bayar" value="<?= e($_POST['tanggal_bayar'] ?? date('Y-m-d')) ?>" required>
  <button>Catat pembayaran</button>
</form>
<?php else: ?>
<p class="catatan">Tidak ada booking yang perlu dibayar. Buat booking di menu <a href="booking.php">Jadwal Booking</a>.</p>
<?php endif; ?>

<div class="tabel-wrap">
<table>
  <tr><th>ID</th><th>Booking</th><th>Pelanggan</th><th>Tanggal</th><th>Jumlah</th><th>Metode</th><th>Status</th><th>Aksi</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= (int)$r['id_pembayaran'] ?></td>
    <td>#<?= (int)$r['id_booking'] ?> <?= e($r['nama_paket']) ?></td>
    <td><?= e($r['nama_pelanggan']) ?></td>
    <td><?= e($r['tanggal_bayar']) ?></td>
    <td><?= rp($r['jumlah_bayar']) ?></td>
    <td><?= e($r['metode']) ?></td>
    <td>
      <form method="post" class="inline">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="status">
        <input type="hidden" name="id" value="<?= (int)$r['id_pembayaran'] ?>">
        <select name="status" title="Status saat ini: <?= e($r['status']) ?>">
          <?php foreach ($statusValid as $x): ?><option<?= $r['status'] === $x ? ' selected' : '' ?>><?= $x ?></option><?php endforeach; ?>
        </select>
        <button class="kecil">Simpan</button>
      </form>
    </td>
    <td class="aksi"><a href="invoice.php?id=<?= (int)$r['id_pembayaran'] ?>" target="_blank">Cetak invoice</a></td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="8" class="kosong">Belum ada pembayaran</td></tr><?php endif; ?>
</table>
</div>
