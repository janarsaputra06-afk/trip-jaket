<?php
require_once 'config.php'; require_login();
$items = read_data('peralatan');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $item = ['id'=>$id ?: next_id($items), 'nama'=>trim($_POST['nama'] ?? ''), 'kategori'=>trim($_POST['kategori'] ?? ''), 'harga'=>(float)($_POST['harga'] ?? 0), 'stok'=>(int)($_POST['stok'] ?? 0)];
        if ($item['nama'] === '' || $item['harga'] < 0 || $item['stok'] < 0) { set_flash('Periksa kembali data peralatan.', 'danger'); }
        else {
            $found = false;
            foreach ($items as &$old) { if ((int)$old['id'] === $id && $id) { $old = $item; $found = true; break; } }
            unset($old);
            if (!$found) $items[] = $item;
            write_data('peralatan', $items); set_flash('Data peralatan berhasil disimpan.');
        }
    } elseif ($action === 'delete') {
        $items = array_values(array_filter($items, fn($x)=>(int)$x['id'] !== (int)($_POST['id'] ?? 0)));
        write_data('peralatan', $items); set_flash('Data peralatan berhasil dihapus.');
    }
    header('Location: peralatan.php'); exit;
}
$edit = null;
if (isset($_GET['edit'])) foreach ($items as $x) if ((int)$x['id'] === (int)$_GET['edit']) $edit = $x;
$page_title = 'Data Peralatan'; require 'partials/header.php';
?>
<div class="page-intro"><div><h2>Data Peralatan</h2><p>Kelola daftar barang yang tersedia untuk disewakan.</p></div></div>
<div class="two-column">
<section class="panel form-panel"><div class="panel-heading"><div><h3><?= $edit ? 'Edit Peralatan' : 'Tambah Peralatan' ?></h3><p>Lengkapi informasi peralatan.</p></div></div>
<form method="post" class="form-grid">
<input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
<label class="full-field">Nama Peralatan<input name="nama" required value="<?= e($edit['nama'] ?? '') ?>" placeholder="Contoh: Kursi Futura"></label>
<label>Kategori<input name="kategori" required value="<?= e($edit['kategori'] ?? '') ?>" placeholder="Contoh: Furniture"></label>
<label>Harga Sewa / Hari<input type="number" name="harga" min="0" required value="<?= e($edit['harga'] ?? '') ?>" placeholder="5000"></label>
<label>Stok Tersedia<input type="number" name="stok" min="0" required value="<?= e($edit['stok'] ?? '') ?>" placeholder="100"></label>
<div class="form-actions full-field"><button class="btn primary" type="submit"><?= $edit ? 'Simpan Perubahan' : '＋ Tambahkan' ?></button><?php if ($edit): ?><a class="btn light" href="peralatan.php">Batal</a><?php endif; ?></div>
</form></section>
<section class="panel"><div class="panel-heading"><div><h3>Petunjuk</h3><p>Informasi pengelolaan barang.</p></div></div><ul class="tips"><li>Masukkan nama peralatan dengan jelas.</li><li>Harga dihitung per unit untuk satu hari.</li><li>Stok digunakan sebagai acuan ketersediaan.</li><li>Pastikan stok diperbarui setelah perubahan inventaris.</li></ul></section>
</div>
<div class="panel"><div class="panel-heading"><div><h3>Daftar Peralatan</h3><p><?= count($items) ?> jenis peralatan terdaftar.</p></div></div><div class="table-wrap"><table><thead><tr><th>No.</th><th>Nama</th><th>Kategori</th><th>Harga / Hari</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
<?php if (!$items): ?><tr><td colspan="6" class="empty">Belum ada data. Tambahkan peralatan melalui formulir.</td></tr><?php else: foreach ($items as $i=>$x): ?><tr><td><?= $i+1 ?></td><td><b><?= e($x['nama']) ?></b></td><td><?= e($x['kategori']) ?></td><td><?= rupiah($x['harga']) ?></td><td><?= e($x['stok']) ?></td><td class="actions"><a class="btn tiny light" href="?edit=<?= e($x['id']) ?>">Edit</a><form method="post" onsubmit="return confirm('Hapus peralatan ini?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($x['id']) ?>"><button class="btn tiny danger-btn">Hapus</button></form></td></tr><?php endforeach; endif; ?>
</tbody></table></div></div>
<?php require 'partials/footer.php'; ?>
