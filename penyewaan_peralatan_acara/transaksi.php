<?php
require_once 'config.php'; require_login();
$items=read_data('transaksi'); $peralatan=read_data('peralatan'); $pelanggan=read_data('pelanggan');
if($_SERVER['REQUEST_METHOD']==='POST'){
 $action=$_POST['action']??'';
 if($action==='save'){
  $pid=(int)($_POST['pelanggan_id']??0);$eid=(int)($_POST['peralatan_id']??0);$qty=max(1,(int)($_POST['jumlah']??1));$days=max(1,(int)($_POST['lama']??1));
  $p=null;$b=null;foreach($pelanggan as $x)if((int)$x['id']===$pid)$p=$x;foreach($peralatan as $x)if((int)$x['id']===$eid)$b=$x;
  if(!$p||!$b){set_flash('Pilih pelanggan dan peralatan yang valid.','danger');}
  elseif($qty>(int)$b['stok']){set_flash('Jumlah penyewaan melebihi stok yang tersedia.','danger');}
  else{
   $total=(float)$b['harga']*$qty*$days;
   $items[]=['id'=>next_id($items),'kode'=>'TRX-'.date('ymd').'-'.str_pad((string)next_id($items),3,'0',STR_PAD_LEFT),'pelanggan_id'=>$pid,'pelanggan_nama'=>$p['nama'],'peralatan_id'=>$eid,'peralatan_nama'=>$b['nama'],'jumlah'=>$qty,'lama'=>$days,'tanggal_sewa'=>$_POST['tanggal_sewa']??date('Y-m-d'),'tanggal_kembali'=>date('Y-m-d',strtotime(($_POST['tanggal_sewa']??date('Y-m-d'))." +$days days")),'total'=>$total,'status_bayar'=>$_POST['status_bayar']??'Belum Lunas','status_kembali'=>'Belum Kembali'];
   write_data('transaksi',$items);set_flash('Transaksi penyewaan berhasil dibuat.');
  }
 }
 header('Location: transaksi.php');exit;
}
$page_title='Transaksi Penyewaan';require 'partials/header.php';
?>
<div class="page-intro"><div><h2>Transaksi Penyewaan</h2><p>Catat pemesanan peralatan oleh pelanggan.</p></div></div>
<?php if(!$peralatan||!$pelanggan):?><div class="alert warning">Sebelum membuat transaksi, tambahkan minimal satu data peralatan dan satu data pelanggan.</div><?php endif;?>
<div class="panel form-panel"><div class="panel-heading"><div><h3>Buat Transaksi Baru</h3><p>Isi rincian penyewaan di bawah ini.</p></div></div>
<form method="post" class="form-grid"><input type="hidden" name="action" value="save">
<label>Pelanggan<select name="pelanggan_id" required><option value="">Pilih pelanggan</option><?php foreach($pelanggan as $p):?><option value="<?= e($p['id']) ?>"><?= e($p['nama']) ?></option><?php endforeach;?></select></label>
<label>Peralatan<select name="peralatan_id" required><option value="">Pilih peralatan</option><?php foreach($peralatan as $b):?><option value="<?= e($b['id']) ?>"><?= e($b['nama']) ?> — <?= rupiah($b['harga']) ?>/hari (stok <?= e($b['stok']) ?>)</option><?php endforeach;?></select></label>
<label>Tanggal Sewa<input type="date" name="tanggal_sewa" value="<?= date('Y-m-d') ?>" required></label>
<label>Jumlah Unit<input type="number" name="jumlah" min="1" value="1" required></label>
<label>Lama Sewa (hari)<input type="number" name="lama" min="1" value="1" required></label>
<label>Status Pembayaran<select name="status_bayar"><option>Belum Lunas</option><option>Lunas</option></select></label>
<div class="form-actions full-field"><button class="btn primary" <?= (!$peralatan||!$pelanggan)?'disabled':'' ?>>＋ Simpan Transaksi</button></div>
</form><p class="helper">Total dihitung otomatis oleh sistem: harga per hari × jumlah unit × lama sewa.</p></div>
<div class="panel"><div class="panel-heading"><div><h3>Riwayat Transaksi</h3><p><?= count($items) ?> transaksi tercatat.</p></div></div><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Pelanggan</th><th>Peralatan</th><th>Qty</th><th>Tanggal</th><th>Total</th><th>Pembayaran</th><th>Pengembalian</th></tr></thead><tbody>
<?php if(!$items):?><tr><td colspan="8" class="empty">Belum ada transaksi penyewaan.</td></tr><?php else:foreach(array_reverse($items) as $t):?><tr><td><b><?= e($t['kode']) ?></b></td><td><?= e($t['pelanggan_nama']) ?></td><td><?= e($t['peralatan_nama']) ?></td><td><?= e($t['jumlah']) ?> × <?= e($t['lama']) ?> hari</td><td><?= e($t['tanggal_sewa']) ?></td><td><?= rupiah($t['total']) ?></td><td><span class="status <?= $t['status_bayar']==='Lunas'?'paid':'pending' ?>"><?= e($t['status_bayar']) ?></span></td><td><?= e($t['status_kembali']) ?></td></tr><?php endforeach;endif;?>
</tbody></table></div></div>
<?php require 'partials/footer.php';?>
