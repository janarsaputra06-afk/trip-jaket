<?php
require_once 'config.php';require_login();$items=read_data('transaksi');
$total=count($items);$lunas=array_filter($items,fn($x)=>($x['status_bayar']??'')==='Lunas');$pendapatan=array_sum(array_map(fn($x)=>(float)$x['total'],$lunas));
$page_title='Laporan';require 'partials/header.php';
?>
<div class="page-intro"><div><h2>Laporan Penyewaan</h2><p>Ringkasan seluruh transaksi yang tersimpan.</p></div><button class="btn primary" onclick="window.print()">Cetak Laporan</button></div>
<div class="stats-grid three">
 <div class="stat-card"><div class="stat-icon blue">▤</div><div><span>Total Transaksi</span><strong><?= $total ?></strong><small>Seluruh transaksi</small></div></div>
 <div class="stat-card"><div class="stat-icon green">Rp</div><div><span>Pendapatan Lunas</span><strong class="money"><?= rupiah($pendapatan) ?></strong><small>Dari pembayaran lunas</small></div></div>
 <div class="stat-card"><div class="stat-icon orange">◷</div><div><span>Belum Lunas</span><strong><?= count(array_filter($items,fn($x)=>($x['status_bayar']??'')!=='Lunas')) ?></strong><small>Transaksi menunggu pembayaran</small></div></div>
</div>
<div class="panel"><div class="panel-heading"><div><h3>Detail Laporan Transaksi</h3><p>Data transaksi penyewaan peralatan acara.</p></div></div><div class="table-wrap"><table><thead><tr><th>No.</th><th>Kode</th><th>Pelanggan</th><th>Peralatan</th><th>Tanggal Sewa</th><th>Tanggal Kembali</th><th>Total</th><th>Pembayaran</th><th>Pengembalian</th></tr></thead><tbody>
<?php if(!$items):?><tr><td colspan="9" class="empty">Belum ada data laporan.</td></tr><?php else:foreach($items as $i=>$t):?><tr><td><?= $i+1 ?></td><td><?= e($t['kode']) ?></td><td><?= e($t['pelanggan_nama']) ?></td><td><?= e($t['peralatan_nama']) ?> (<?= e($t['jumlah']) ?>)</td><td><?= e($t['tanggal_sewa']) ?></td><td><?= e($t['tanggal_kembali']) ?></td><td><?= rupiah($t['total']) ?></td><td><?= e($t['status_bayar']) ?></td><td><?= e($t['status_kembali']) ?></td></tr><?php endforeach;endif;?>
</tbody></table></div></div>
<?php require 'partials/footer.php';?>
