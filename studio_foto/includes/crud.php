<?php
/**
 * CRUD generik (tambah, ubah, hapus, cari) – dipakai oleh Paket Foto & Data Pelanggan.
 *
 * $cfg = [
 *   'tabel'  => 'paket_foto',
 *   'pk'     => 'id_paket',
 *   'judul'  => 'Kelola Paket Foto',
 *   'field'  => ['kolom' => ['label' => 'Nama', 'type' => 'text|number|email|textarea']],
 *   'format' => ['kolom' => fn($v) => ...]   // opsional, untuk tampilan tabel
 * ]
 */
function crud(array $cfg): void
{
    $pdo   = db();
    $t     = $cfg['tabel'];
    $pk    = $cfg['pk'];
    $field = $cfg['field'];
    $cols  = array_keys($field);
    $self  = basename($_SERVER['PHP_SELF']);
    $err   = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $aksi = $_POST['aksi'] ?? 'simpan';

        if ($aksi === 'hapus') {
            $pdo->prepare("DELETE FROM $t WHERE $pk=?")->execute([(int)($_POST[$pk] ?? 0)]);
            flash('ok', 'Data berhasil dihapus.');
            redirect($self);
        }

        // simpan (tambah / ubah)
        $v = [];
        foreach ($cols as $c) {
            $v[$c] = trim($_POST[$c] ?? '');
            if ($v[$c] === '') {
                $err = 'Data belum lengkap! Isi semua kolom.';
            }
        }
        if (!$err) {
            foreach ($field as $c => $f) {
                if (($f['type'] ?? '') === 'number' && !(ctype_digit($v[$c]) && (int)$v[$c] > 0)) {
                    $err = $f['label'] . ' harus berupa angka lebih dari 0.';
                }
                if (($f['type'] ?? '') === 'email' && !filter_var($v[$c], FILTER_VALIDATE_EMAIL)) {
                    $err = 'Format email tidak valid.';
                }
            }
        }
        if (!$err) {
            $id = (int)($_POST[$pk] ?? 0);
            if ($id) {
                $sql = "UPDATE $t SET " . implode('=?,', $cols) . "=? WHERE $pk=?";
                $pdo->prepare($sql)->execute([...array_values($v), $id]);
            } else {
                $sql = "INSERT INTO $t(" . implode(',', $cols) . ') VALUES(' . implode(',', array_fill(0, count($cols), '?')) . ')';
                $pdo->prepare($sql)->execute(array_values($v));
            }
            flash('ok', 'Data berhasil disimpan.');
            redirect($self);
        }
        $ed = $v + [$pk => (int)($_POST[$pk] ?? 0)];   // pertahankan isian saat gagal
    } else {
        $ed = [];
        if (isset($_GET['edit'])) {
            $s = $pdo->prepare("SELECT * FROM $t WHERE $pk=?");
            $s->execute([(int)$_GET['edit']]);
            $ed = $s->fetch() ?: [];
        }
    }

    // pencarian
    $q = trim($_GET['q'] ?? '');
    $w = '';
    $par = [];
    if ($q !== '') {
        $w   = ' WHERE ' . implode(' LIKE ? OR ', $cols) . ' LIKE ?';
        $par = array_fill(0, count($cols), "%$q%");
    }
    $s = $pdo->prepare("SELECT * FROM $t$w ORDER BY $pk DESC");
    $s->execute($par);
    $rows = $s->fetchAll();

    render('crud', [
        'cfg' => $cfg, 'err' => $err, 'ed' => $ed, 'q' => $q, 'rows' => $rows,
    ], $cfg['judul']);
}
