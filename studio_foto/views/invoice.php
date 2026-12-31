<?php /** Variabel: $r $dibayar $sisa $noInvoice */ ?>
<div class="invoice">
  <p class="no-invoice"><?= e($noInvoice) ?></p>
  <p>Pelanggan: <b><?= e($r['nama_pelanggan']) ?></b><br>
     Alamat: <?= e($r['alamat']) ?><br>
     Paket: <?= e($r['nama_paket']) ?> (sesi <?= e($r['tanggal_sesi']) ?>)</p>
  <div class="tabel-wrap">
  <table>
    <tr>
      <th>Harga paket</th>
      <th>Pembayaran ini (<?= e($r['tanggal_bayar']) ?>, <?= e($r['metode']) ?>)</th>
      <th>Total dibayar</th>
      <th>Sisa tagihan</th>
    </tr>
    <tr>
      <td><?= rp($r['harga']) ?></td>
      <td><?= rp($r['jumlah_bayar']) ?></td>
      <td><?= rp($dibayar) ?></td>
      <td><?= rp($sisa) ?></td>
    </tr>
  </table>
  </div>
  <p class="noprint">
    <button onclick="window.print()">Cetak / Simpan PDF</button>
    <a class="btn-abu" href="pembayaran.php">Kembali</a>
  </p>
</div>
