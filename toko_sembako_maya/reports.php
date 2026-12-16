<?php
require_once __DIR__ . '/auth.php'; require_owner();
$title='Laporan Penjualan';
$from=$_GET['from']??date('Y-m-01'); $to=$_GET['to']??date('Y-m-d');
if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$from)||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$to)||$from>$to){$from=date('Y-m-01');$to=date('Y-m-d');}
$st=$pdo->prepare('SELECT COUNT(*) AS count_tx,COALESCE(SUM(total),0) AS total_sales FROM sales WHERE DATE(created_at) BETWEEN ? AND ?');
$st->execute([$from,$to]); $summary=$st->fetch();
$st=$pdo->prepare('SELECT s.invoice_no,s.created_at,s.total,u.name FROM sales s JOIN users u ON u.id=s.user_id WHERE DATE(s.created_at) BETWEEN ? AND ? ORDER BY s.created_at DESC');
$st->execute([$from,$to]); $rows=$st->fetchAll();
require 'header.php';
?>
<section class="panel"><div class="panel-heading"><div><h3>Filter periode</h3><p>Pilih rentang tanggal untuk melihat laporan.</p></div></div><form class="filter-form"><div><label>Dari tanggal</label><input type="date" name="from" value="<?= e($from) ?>"></div><div><label>Sampai tanggal</label><input type="date" name="to" value="<?= e($to) ?>"></div><button class="btn">Tampilkan laporan</button></form></section>
<div class="stats-grid two"><div class="stat-card"><p>Total penjualan</p><h3><?= rupiah($summary['total_sales']) ?></h3><small>Periode <?= date('d/m/Y',strtotime($from)) ?> – <?= date('d/m/Y',strtotime($to)) ?></small></div><div class="stat-card"><p>Jumlah transaksi</p><h3><?= e($summary['count_tx']) ?></h3><small>Transaksi pada periode terpilih</small></div></div>
<section class="panel"><div class="panel-heading"><div><h3>Rincian penjualan</h3><p>Data transaksi berdasarkan periode.</p></div><button class="btn btn-muted" onclick="window.print()">Cetak laporan</button></div><div class="table-wrap"><table><thead><tr><th>No. Invoice</th><th>Tanggal</th><th>Kasir</th><th>Total</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e($r['invoice_no']) ?></td><td><?= date('d/m/Y H:i',strtotime($r['created_at'])) ?></td><td><?= e($r['name']) ?></td><td><b><?= rupiah($r['total']) ?></b></td></tr><?php endforeach; ?><?php if(!$rows): ?><tr><td colspan="4" class="empty">Tidak ada transaksi pada periode ini.</td></tr><?php endif; ?></tbody></table></div></section>
<?php require 'footer.php'; ?>
