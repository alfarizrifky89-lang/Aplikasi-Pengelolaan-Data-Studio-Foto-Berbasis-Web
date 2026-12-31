<?php /** Variabel: $err $periode $lap $detail $q $rows */ ?>
<?php if ($lap): $total = 0; ?>
  <h3><?= e($lap['tipe_laporan']) ?> - <?= e($lap['periode']) ?> <small>(dibuat <?= e($lap['tanggal_dibuat']) ?>)</small></h3>
  <div class="tabel-wrap">
  <table>
    <tr><th>Tanggal</th><th>Pelanggan</th><th>Paket</th><th>Metode</th><th>Jumlah</th></tr>
    <?php foreach ($detail as $r): $total += $r['jumlah_bayar']; ?>
    <tr>
      <td><?= e($r['tanggal_bayar']) ?></td>
      <td><?= e($r['nama_pelanggan']) ?></td>
      <td><?= e($r['nama_paket']) ?></td>
      <td><?= e($r['metode']) ?></td>
      <td><?= rp($r['jumlah_bayar']) ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$detail): ?><tr><td colspan="5" class="kosong">Tidak ada data pada periode ini.</td></tr><?php endif; ?>
    <tr class="total"><th colspan="4">Total</th><th><?= rp($total) ?></th></tr>
  </table>
  </div>
  <p class="noprint">
    <button onclick="window.print()">Cetak laporan / Simpan PDF</button>
    <a class="btn-abu" href="laporan.php">Kembali</a>
  </p>
<?php else: ?>
  <?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>
  <form method="post" class="baris">
    <?= csrf_field() ?>
    <select name="periode"><?php foreach ($periode as $p): ?><option><?= e($p) ?></option><?php endforeach; ?></select>
    <button>Buat laporan penjualan</button>
  </form>
  <form method="get" class="baris">
    <input name="q" placeholder="Cari laporan..." value="<?= e($q) ?>">
    <button>Cari</button>
  </form>
  <div class="tabel-wrap">
  <table>
    <tr><th>ID</th><th>Periode</th><th>Tipe</th><th>Tanggal dibuat</th><th>Aksi</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= (int)$r['id_laporan'] ?></td>
      <td><?= e($r['periode']) ?></td>
      <td><?= e($r['tipe_laporan']) ?></td>
      <td><?= e($r['tanggal_dibuat']) ?></td>
      <td class="aksi"><a href="?lihat=<?= (int)$r['id_laporan'] ?>">Lihat / cetak</a></td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="5" class="kosong">Data tidak ada</td></tr><?php endif; ?>
  </table>
  </div>
<?php endif; ?>
