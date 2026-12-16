<?php
require_once __DIR__ . '/auth.php'; require_login();
$title='Kasir / Penjualan'; $error=''; $success='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $items=json_decode($_POST['cart']??'[]',true); $paid=(float)($_POST['paid']??0);
    if (!is_array($items)||count($items)===0) $error='Keranjang masih kosong.';
    else {
        try {
            $pdo->beginTransaction();
            $normalized=[]; $total=0;
            $lock=$pdo->prepare('SELECT id,name,price,stock FROM products WHERE id=? FOR UPDATE');
            foreach($items as $item) {
                $pid=(int)($item['id']??0); $qty=(int)($item['qty']??0);
                if($pid<1||$qty<1) throw new RuntimeException('Barang atau jumlah tidak valid.');
                $lock->execute([$pid]); $p=$lock->fetch();
                if(!$p) throw new RuntimeException('Barang tidak ditemukan.');
                if($p['stock']<$qty) throw new RuntimeException('Stok '.$p['name'].' tidak mencukupi.');
                $subtotal=(float)$p['price']*$qty; $total+=$subtotal;
                $normalized[]=['product'=>$p,'qty'=>$qty,'subtotal'=>$subtotal];
            }
            if($paid<$total) throw new RuntimeException('Nominal pembayaran kurang dari total belanja.');
            $invoice='INV'.date('YmdHis').random_int(10,99);
            $st=$pdo->prepare('INSERT INTO sales(invoice_no,user_id,total,paid,change_amount) VALUES(?,?,?,?,?)');
            $st->execute([$invoice,$_SESSION['user']['id'],$total,$paid,$paid-$total]); $saleId=(int)$pdo->lastInsertId();
            $itemInsert=$pdo->prepare('INSERT INTO sale_items(sale_id,product_id,product_name,price,quantity,subtotal) VALUES(?,?,?,?,?,?)');
            $stockUpdate=$pdo->prepare('UPDATE products SET stock=stock-? WHERE id=?');
            foreach($normalized as $row) {
                $p=$row['product']; $itemInsert->execute([$saleId,$p['id'],$p['name'],$p['price'],$row['qty'],$row['subtotal']]);
                $stockUpdate->execute([$row['qty'],$p['id']]);
            }
            $pdo->commit();
            header('Location: transactions.php?invoice='.urlencode($invoice)); exit;
        } catch(Throwable $e) {
            if($pdo->inTransaction()) $pdo->rollBack();
            $error=$e instanceof RuntimeException?$e->getMessage():'Transaksi gagal disimpan. Tidak ada stok yang dikurangi.';
        }
    }
}
$products=$pdo->query('SELECT id,code,name,category,price,stock FROM products ORDER BY name')->fetchAll();
require 'header.php';
?>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<div class="pos-layout"><section class="panel"><div class="panel-heading"><div><h3>Pilih barang</h3><p>Pilih barang untuk dimasukkan ke keranjang.</p></div></div><input id="productSearch" class="search-input" placeholder="Cari nama barang..."><div class="product-grid" id="productGrid">
<?php foreach($products as $p): ?><button type="button" class="product-tile" data-id="<?= $p['id'] ?>" data-name="<?= e($p['name']) ?>" data-price="<?= e($p['price']) ?>" data-stock="<?= $p['stock'] ?>" <?= $p['stock']<1?'disabled':'' ?>><span class="product-symbol">▦</span><b><?= e($p['name']) ?></b><small><?= e($p['code']) ?> · Stok <?= $p['stock'] ?></small><strong><?= rupiah($p['price']) ?></strong></button><?php endforeach; ?>
</div></section>
<section class="panel cart-panel"><div class="panel-heading"><div><h3>Keranjang</h3><p>Daftar barang yang dibeli.</p></div><button type="button" class="text-link" id="clearCart">Kosongkan</button></div><div id="cartItems" class="cart-items"><p class="empty">Belum ada barang dipilih.</p></div><div class="cart-summary"><div><span>Total belanja</span><b id="cartTotal">Rp 0</b></div><form method="post" id="checkoutForm"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="cart" id="cartData"><label>Uang diterima (Rp)</label><input type="number" min="0" step="100" name="paid" id="paidInput" required placeholder="Masukkan pembayaran"><button class="btn full" type="submit">Proses transaksi</button></form><p class="muted tiny">Stok hanya berkurang jika transaksi berhasil disimpan.</p></div></section></div>
<script>window.POS_PRODUCTS = <?= json_encode($products,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>;</script>
<?php require 'footer.php'; ?>
