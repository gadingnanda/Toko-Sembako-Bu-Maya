<?php
require_once __DIR__ . '/auth.php'; require_login();
$title='Data Barang'; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $action=$_POST['action']??'';
    if ($action==='delete') {
        if ($_SESSION['user']['role']!=='owner') { $error='Hanya pemilik yang dapat menghapus barang.'; }
        else {
            try { $st=$pdo->prepare('DELETE FROM products WHERE id=?'); $st->execute([(int)$_POST['id']]); }
            catch(PDOException $e) { $error='Barang tidak dapat dihapus karena sudah digunakan pada transaksi.'; }
        }
    } else {
        $id=(int)($_POST['id']??0); $code=trim($_POST['code']??''); $name=trim($_POST['name']??'');
        $category=trim($_POST['category']??'Umum'); $price=(float)($_POST['price']??0); $stock=(int)($_POST['stock']??-1);
        if ($code===''||$name===''||$price<0||$stock<0) $error='Lengkapi data dengan benar. Harga dan stok tidak boleh negatif.';
        else {
            try {
                if ($id) { $st=$pdo->prepare('UPDATE products SET code=?,name=?,category=?,price=?,stock=? WHERE id=?'); $st->execute([$code,$name,$category,$price,$stock,$id]); }
                else { $st=$pdo->prepare('INSERT INTO products(code,name,category,price,stock) VALUES(?,?,?,?,?)'); $st->execute([$code,$name,$category,$price,$stock]); }
            } catch(PDOException $e) { $error='Kode barang sudah digunakan atau data tidak valid.'; }
        }
    }
    if (!$error) { header('Location: products.php'); exit; }
}
$q=trim($_GET['q']??'');
$st=$pdo->prepare('SELECT * FROM products WHERE name LIKE ? OR code LIKE ? ORDER BY name');
$st->execute(["%$q%","%$q%"]); $products=$st->fetchAll();
$edit=null; if(isset($_GET['edit'])) { $st=$pdo->prepare('SELECT * FROM products WHERE id=?'); $st->execute([(int)$_GET['edit']]); $edit=$st->fetch(); }
require 'header.php';
?>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<div class="content-grid">
<section class="panel"><div class="panel-heading"><div><h3><?= $edit?'Ubah barang':'Tambah barang' ?></h3><p>Masukkan informasi barang dan persediaan.</p></div></div>
<form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= e($edit['id']??'') ?>">
<div class="field"><label>Kode barang</label><input name="code" required value="<?= e($edit['code']??'') ?>" placeholder="Contoh: BRG009"></div>
<div class="field"><label>Nama barang</label><input name="name" required value="<?= e($edit['name']??'') ?>" placeholder="Nama barang"></div>
<div class="field"><label>Kategori</label><input name="category" value="<?= e($edit['category']??'Umum') ?>"></div>
<div class="field"><label>Harga (Rp)</label><input type="number" min="0" step="100" name="price" required value="<?= e($edit['price']??'') ?>"></div>
<div class="field"><label>Stok</label><input type="number" min="0" name="stock" required value="<?= e($edit['stock']??'0') ?>"></div>
<div class="field form-actions"><button class="btn"><?= $edit?'Simpan perubahan':'Tambah barang' ?></button><?php if($edit): ?><a class="btn btn-muted" href="products.php">Batal</a><?php endif; ?></div></form></section>
<section class="panel"><div class="panel-heading"><div><h3>Informasi</h3><p>Pengelolaan katalog barang.</p></div></div><div class="info-box"><b>Catatan stok</b><p>Stok otomatis berkurang ketika transaksi penjualan berhasil. Pengubahan stok manual tersedia melalui formulir barang.</p></div><div class="info-box"><b>Hak akses</b><p>Pemilik dapat menghapus barang. Kasir dapat melihat dan menambah atau mengubah data barang.</p></div></section></div>
<section class="panel"><div class="panel-heading"><div><h3>Daftar barang</h3><p><?= count($products) ?> barang ditemukan.</p></div><form class="search-form"><input name="q" value="<?= e($q) ?>" placeholder="Cari nama atau kode barang"><button class="btn btn-dark">Cari</button></form></div>
<div class="table-wrap"><table><thead><tr><th>Kode</th><th>Nama barang</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($products as $p): ?><tr><td><?= e($p['code']) ?></td><td><b><?= e($p['name']) ?></b></td><td><?= e($p['category']) ?></td><td><?= rupiah($p['price']) ?></td><td><span class="<?= $p['stock']<=5?'stock-low':'stock-ok' ?>"><?= e($p['stock']) ?></span></td><td class="actions"><a href="?edit=<?= $p['id'] ?>">Edit</a><?php if($_SESSION['user']['role']==='owner'): ?><form method="post" onsubmit="return confirm('Hapus barang ini?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="link-danger">Hapus</button></form><?php endif; ?></td></tr><?php endforeach; ?>
<?php if(!$products): ?><tr><td colspan="6" class="empty">Barang tidak ditemukan.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php require 'footer.php'; ?>
