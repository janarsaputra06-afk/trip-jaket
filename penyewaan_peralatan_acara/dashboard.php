<?php
require_once 'config.php'; require_login();
$page_title = 'Dashboard';
$peralatan = read_data('peralatan'); $pelanggan = read_data('pelanggan'); $transaksi = read_data('transaksi');
$total_stok = array_sum(array_map(fn($x) => (int)($x['stok'] ?? 0), $peralatan));
$total_pendapatan = array_sum(array_map(fn($x) => (float)($x['total'] ?? 0), array_filter($transaksi, fn($x) => ($x['status_bayar'] ?? '') === 'Lunas')));
$recent = array_slice(array_reverse($transaksi), 0, 5);
require 'partials/header.php';
?>
<div class="welcome"><div><h2>Selamat datang, Admin! 👋</h2><p>Berikut ringkasan aktivitas penyewaan peralatan acara.</p></div><a class="btn primary" href="transaksi.php">＋ Buat Penyewaan</a></div>
<div class="stats-grid">
 <div class="stat-card"><div class="stat-icon blue">▣</div><div><span>Total Peralatan</span><strong><?= count($peralatan) ?></strong><small>Jenis barang</small></div></div>
 <div class="stat-card"><div class="stat-icon purple">♙</div><div><span>Total Pelanggan</span><strong><?= count($pelanggan) ?></strong><small>Pelanggan terdaftar</small></div></div>
 <div class="stat-card"><div class="stat-icon orange">▤</div><div><span>Total Transaksi</span><strong><?= count($transaksi) ?></strong><small>Seluruh penyewaan</small></div></div>
 <div class="stat-card"><div class="stat-icon green">Rp</div><div><span>Pendapatan Lunas</span><strong class="money"><?= rupiah($total_pendapatan) ?></strong><small>Total pembayaran lunas</small></div></div>
</div>
<div class="panel">
 <div class="panel-heading"><div><h3>Transaksi Terbaru</h3><p>Lima transaksi terakhir yang dicatat.</p></div><a class="text-link" href="transaksi.php">Lihat semua →</a></div>
 <div class="table-wrap"><table><thead><tr><th>Kode</th><th>Pelanggan</th><th>Tanggal Sewa</th><th>Total</th><th>Status</th></tr></thead><tbody>
 <?php if (!$recent): ?><tr><td colspan="5" class="empty">Belum ada transaksi penyewaan.</td></tr><?php else: foreach ($recent as $t): ?>
 <tr><td><b><?= e($t['kode']) ?></b></td><td><?= e($t['pelanggan_nama']) ?></td><td><?= e($t['tanggal_sewa']) ?></td><td><?= rupiah($t['total']) ?></td><td><span class="status <?= ($t['status_bayar'] ?? '') === 'Lunas' ? 'paid' : 'pending' ?>"><?= e($t['status_bayar'] ?? 'Belum Lunas') ?></span></td></tr>
 <?php endforeach; endif; ?>
 </tbody></table></div>
</div>
<div class="note-box"><b>Informasi penyimpanan:</b> Aplikasi ini tidak memakai database MySQL. Data disimpan dalam file JSON di folder <code>data</code>.</div>
<?php require 'partials/footer.php'; ?>
