<?php
require_once 'config.php';require_login();$items=read_data('transaksi');
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)($_POST['id']??0);foreach($items as &$t){if((int)$t['id']===$id){$t['status_kembali']='Sudah Kembali';break;}}unset($t);write_data('transaksi',$items);set_flash('Status pengembalian berhasil diperbarui.');header('Location: pengembalian.php');exit;
}
$page_title='Pengembalian';require 'partials/header.php';
?>
<div class="page-intro"><div><h2>Pengembalian Peralatan</h2><p>Pantau status pengembalian barang dari pelanggan.</p></div></div>
<div class="panel"><div class="panel-heading"><div><h3>Daftar Pengembalian</h3><p>Transaksi yang belum dan sudah dikembalikan.</p></div></div><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Pelanggan</th><th>Peralatan</th><th>Jumlah</th><th>Rencana Kembali</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php if(!$items):?><tr><td colspan="7" class="empty">Belum ada transaksi.</td></tr><?php else:foreach(array_reverse($items) as $t):?><tr><td><b><?= e($t['kode']) ?></b></td><td><?= e($t['pelanggan_nama']) ?></td><td><?= e($t['peralatan_nama']) ?></td><td><?= e($t['jumlah']) ?></td><td><?= e($t['tanggal_kembali']) ?></td><td><span class="status <?= $t['status_kembali']==='Sudah Kembali'?'paid':'pending' ?>"><?= e($t['status_kembali']) ?></span></td><td><?php if($t['status_kembali']!=='Sudah Kembali'):?><form method="post" onsubmit="return confirm('Konfirmasi barang sudah dikembalikan?')"><input type="hidden" name="id" value="<?= e($t['id']) ?>"><button class="btn tiny primary">Konfirmasi</button></form><?php else:?><span class="muted">Selesai</span><?php endif;?></td></tr><?php endforeach;endif;?>
</tbody></table></div></div>
<?php require 'partials/footer.php';?>
