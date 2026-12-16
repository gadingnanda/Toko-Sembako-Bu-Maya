<?php
require_once __DIR__ . '/auth.php'; require_login();
$title='Riwayat Transaksi';
$q=trim($_GET['q']??'');
$st=$pdo->prepare("SELECT s.*,u.name AS cashier FROM sales s JOIN users u ON u.id=s.user_id WHERE s.invoice_no LIKE ? ORDER BY s.created_at DESC LIMIT 200");
$st->execute(["%$q%"]); $sales=$st->fetchAll();
$detail=null;
if(isset($_GET['invoice'])) {
 $st=$pdo->prepare('SELECT s.*,u.name AS cashier FROM sales s JOIN users u ON u.id=s.user_id WHERE s.invoice_no=?'); $st->execute([$_GET['invoice']]); $detail=$st->fetch();
 if($detail){$st=$pdo->prepare('SELECT * FROM sale_items WHERE sale_id=?');$st->execute([$detail['id']]);$detail['items']=$st->fetchAll();}
}
require 'header.php';
?>
<?php if($detail): ?><section class="panel receipt"><div class="panel-heading"><div><h3>Detail transaksi</h3><p><?= e($detail['invoice_no']) ?></p></div><a class="btn btn-muted" href="transactions.php">Kembali</a></div><div class="receipt-meta"><span>Kasir: <b><?= e($detail['cashier']) ?></b></span><span>Tanggal: <b><?= date('d/m/Y H:i',strtotime($detail['created_at'])) ?></b></span></div><div class="table-wrap"><table><thead><tr><th>Barang</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead><tbody><?php foreach($detail['items'] as $it): ?><tr><td><?= e($it['product_name']) ?></td><td><?= rupiah($it['price']) ?></td><td><?= e($it['quantity']) ?></td><td><?= rupiah($it['subtotal']) ?></td></tr><?php endforeach; ?></tbody></table></div><div class="receipt-total"><p>Total <b><?= rupiah($detail['total']) ?></b></p><p>Dibayar <b><?= rupiah($detail['paid']) ?></b></p><p>Kembalian <b><?= rupiah($detail['change_amount']) ?></b></p></div><button class="btn btn-dark" onclick="window.print()">Cetak bukti</button></section>
<?php else: ?><section class="panel"><div class="panel-heading"><div><h3>Daftar transaksi</h3><p>Riwayat transaksi penjualan yang tersimpan.</p></div><form class="search-form"><input name="q" value="<?= e($q) ?>" placeholder="Cari nomor invoice"><button class="btn btn-dark">Cari</button></form></div><div class="table-wrap"><table><thead><tr><th>No. Invoice</th><th>Tanggal</th><th>Kasir</th><th>Total</th><th>Aksi</th></tr></thead><tbody><?php foreach($sales as $s): ?><tr><td><b><?= e($s['invoice_no']) ?></b></td><td><?= date('d/m/Y H:i',strtotime($s['created_at'])) ?></td><td><?= e($s['cashier']) ?></td><td><b><?= rupiah($s['total']) ?></b></td><td><a href="?invoice=<?= urlencode($s['invoice_no']) ?>">Detail →</a></td></tr><?php endforeach; ?><?php if(!$sales): ?><tr><td colspan="5" class="empty">Belum ada transaksi.</td></tr><?php endif; ?></tbody></table></div></section><?php endif; ?>
<?php require 'footer.php'; ?>
