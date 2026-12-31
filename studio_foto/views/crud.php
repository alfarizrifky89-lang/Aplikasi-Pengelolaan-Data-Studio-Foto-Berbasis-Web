<?php
/** Tampilan CRUD generik. Variabel: $cfg $err $ed $q $rows */
$pk     = $cfg['pk'];
$field  = $cfg['field'];
$format = $cfg['format'] ?? [];
?>
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>

<form method="post" class="baris">
  <?= csrf_field() ?>
  <input type="hidden" name="aksi" value="simpan">
  <input type="hidden" name="<?= $pk ?>" value="<?= e($ed[$pk] ?? '') ?>">
  <?php foreach ($field as $c => $f): ?>
    <input name="<?= $c ?>" type="<?= $f['type'] === 'number' ? 'number' : ($f['type'] === 'email' ? 'email' : 'text') ?>"
           <?= $f['type'] === 'number' ? 'min="1"' : '' ?> placeholder="<?= e($f['label']) ?>" value="<?= e($ed[$c] ?? '') ?>">
  <?php endforeach; ?>
  <button><?= !empty($ed[$pk]) ? 'Simpan perubahan' : 'Tambah' ?></button>
  <?php if (!empty($ed[$pk])): ?><a class="btn-abu" href="<?= e(basename($_SERVER['PHP_SELF'])) ?>">Batal</a><?php endif; ?>
</form>

<form method="get" class="baris">
  <input name="q" placeholder="Cari data..." value="<?= e($q) ?>">
  <button>Cari</button>
  <?php if ($q !== ''): ?><a class="btn-abu" href="<?= e(basename($_SERVER['PHP_SELF'])) ?>">Reset</a><?php endif; ?>
</form>

<div class="tabel-wrap">
<table>
  <tr>
    <th>ID</th>
    <?php foreach ($field as $f): ?><th><?= e($f['label']) ?></th><?php endforeach; ?>
    <th>Aksi</th>
  </tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= (int)$r[$pk] ?></td>
    <?php foreach ($field as $c => $f): ?>
      <td><?= isset($format[$c]) ? e(rp($r[$c])) : e($r[$c]) ?></td>
    <?php endforeach; ?>
    <td class="aksi">
      <a href="?edit=<?= (int)$r[$pk] ?>">Ubah</a>
      <form method="post" class="inline" data-confirm="<?= e($cfg['hapus'] ?? 'Hapus data ini?') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="hapus">
        <input type="hidden" name="<?= $pk ?>" value="<?= (int)$r[$pk] ?>">
        <button class="link bahaya">Hapus</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="<?= count($field) + 2 ?>" class="kosong">Data tidak ada</td></tr><?php endif; ?>
</table>
</div>
