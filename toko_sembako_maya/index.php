<?php
require_once __DIR__ . '/auth.php'; require_login();
$title='Dashboard';
$todaySales=(float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM sales WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$todayCount=(int)$pdo->query("SELECT COUNT(*) FROM sales WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$productCount=(int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$lowStock=(int)$pdo->query("SELECT COUNT(*) FROM products WHERE stock <= 5")->fetchColumn();
$recent=$pdo->query("SELECT s.invoice_no,s.total,s.created_at,u.name FROM sales s JOIN users u ON u.id=s.user_id ORDER BY s.id DESC LIMIT 6")->fetchAll();
require 'header.php';
?>
<section class="welcome"><div><p class="eyebrow light">RINGKASAN TOKO</p><h1>Selamat datang, <?= e($_SESSION['user']['name']) ?>!</h1><p>Pantau aktivitas penjualan dan persediaan Toko Sembako Maya.</p><a class="btn btn-light" href="pos.php">＋ Buat transaksi</a></div><div class="welcome-art">🛒</div></section>
<div class="stats-grid">
<div class="stat-card"><span class="stat-icon purple">Rp</span><p>Penjualan hari ini</p><h3><?= rupiah($todaySales) ?></h3><small>Total nilai transaksi hari ini</small></div>
<div class="stat-card"><span class="stat-icon blue">▧</span><p>Transaksi hari ini</p><h3><?= $todayCount ?></h3><small>Jumlah transaksi tercatat</small></div>
<div class="stat-card"><span class="stat-icon green">▤</span><p>Jenis barang</p><h3><?= $productCount ?></h3><small>Barang dalam katalog</small></div>
<div class="stat-card"><span class="stat-icon orange">!</span><p>Stok menipis</p><h3><?= $lowStock ?></h3><small>Barang dengan stok ≤ 5</small></div>
</div>
<section class="panel"><div class="panel-heading"><div><h3>Transaksi terbaru</h3><p>Enam transaksi terakhir yang tercatat.</p></div><a class="text-link" href="transactions.php">Lihat semua →</a></div>
<div class="table-wrap"><table><thead><tr><th>No. Invoice</th><th>Kasir</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead><tbody>
<?php if (!$recent): ?><tr><td colspan="5" class="empty">Belum ada transaksi. Mulai dari menu Kasir / Penjualan.</td></tr><?php endif; ?>
<?php foreach($recent as $r): ?><tr><td><b><?= e($r['invoice_no']) ?></b></td><td><?= e($r['name']) ?></td><td><?= date('d/m/Y H:i',strtotime($r['created_at'])) ?></td><td><b><?= rupiah($r['total']) ?></b></td><td><span class="status">Selesai</span></td></tr><?php endforeach; ?>
</tbody></table></div></section>
<?php require 'footer.php'; ?>
