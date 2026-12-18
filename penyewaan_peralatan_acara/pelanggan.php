<?php
require_once 'config.php'; require_login(); $items=read_data('pelanggan');
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $action=$_POST['action']??'';
 if($action==='save'){
  $id=(int)($_POST['id']??0); $item=['id'=>$id?:next_id($items),'nama'=>trim($_POST['nama']??''),'telepon'=>trim($_POST['telepon']??''),'alamat'=>trim($_POST['alamat']??'')];
  if($item['nama']===''){set_flash('Nama pelanggan wajib diisi.','danger');}
  else{$found=false;foreach($items as &$old){if((int)$old['id']===$id&&$id){$old=$item;$found=true;break;}}unset($old);if(!$found)$items[]=$item;write_data('pelanggan',$items);set_flash('Data pelanggan berhasil disimpan.');}
 }elseif($action==='delete'){$items=array_values(array_filter($items,fn($x)=>(int)$x['id']!==(int)($_POST['id']??0)));write_data('pelanggan',$items);set_flash('Pelanggan berhasil dihapus.');}
 header('Location: pelanggan.php');exit;
}
$edit=null;if(isset($_GET['edit']))foreach($items as $x)if((int)$x['id']===(int)$_GET['edit'])$edit=$x;
$page_title='Data Pelanggan';require 'partials/header.php';
?>
<div class="page-intro"><div><h2>Data Pelanggan</h2><p>Simpan informasi pelanggan yang melakukan penyewaan.</p></div></div>
<div class="panel form-panel"><div class="panel-heading"><div><h3><?= $edit?'Edit Pelanggan':'Tambah Pelanggan' ?></h3><p>Data kontak pelanggan.</p></div></div>
<form method="post" class="form-grid"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= e($edit['id']??'') ?>">
<label>Nama Pelanggan<input name="nama" required value="<?= e($edit['nama']??'') ?>" placeholder="Nama lengkap"></label>
<label>Nomor Telepon<input name="telepon" value="<?= e($edit['telepon']??'') ?>" placeholder="08xxxxxxxxxx"></label>
<label class="full-field">Alamat<textarea name="alamat" rows="2" placeholder="Alamat pelanggan"><?= e($edit['alamat']??'') ?></textarea></label>
<div class="form-actions full-field"><button class="btn primary"><?= $edit?'Simpan Perubahan':'＋ Tambahkan Pelanggan' ?></button><?php if($edit):?><a class="btn light" href="pelanggan.php">Batal</a><?php endif;?></div></form></div>
<div class="panel"><div class="panel-heading"><div><h3>Daftar Pelanggan</h3><p><?= count($items) ?> pelanggan terdaftar.</p></div></div><div class="table-wrap"><table><thead><tr><th>No.</th><th>Nama</th><th>Telepon</th><th>Alamat</th><th>Aksi</th></tr></thead><tbody>
<?php if(!$items):?><tr><td colspan="5" class="empty">Belum ada data pelanggan.</td></tr><?php else:foreach($items as $i=>$x):?><tr><td><?= $i+1 ?></td><td><b><?= e($x['nama']) ?></b></td><td><?= e($x['telepon']) ?></td><td><?= e($x['alamat']) ?></td><td class="actions"><a class="btn tiny light" href="?edit=<?= e($x['id']) ?>">Edit</a><form method="post" onsubmit="return confirm('Hapus pelanggan ini?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($x['id']) ?>"><button class="btn tiny danger-btn">Hapus</button></form></td></tr><?php endforeach;endif;?>
</tbody></table></div></div>
<?php require 'partials/footer.php';?>
