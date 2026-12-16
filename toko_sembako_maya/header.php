<?php require_once __DIR__ . '/auth.php'; require_login(); $page = basename($_SERVER['PHP_SELF']); ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($title ?? 'Dashboard') ?> | Toko Sembako Maya</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="layout"><aside class="sidebar"><a class="brand" href="index.php"><span class="brand-mark small">M</span><span><b>Toko Maya</b><small>Sistem Penjualan</small></span></a>
<nav>
<a class="<?= $page==='index.php'?'active':'' ?>" href="index.php">▦ <span>Dashboard</span></a>
<a class="<?= $page==='pos.php'?'active':'' ?>" href="pos.php">＋ <span>Kasir / Penjualan</span></a>
<a class="<?= $page==='products.php'?'active':'' ?>" href="products.php">▤ <span>Data Barang</span></a>
<a class="<?= $page==='transactions.php'?'active':'' ?>" href="transactions.php">▧ <span>Riwayat Transaksi</span></a>
<?php if ($_SESSION['user']['role']==='owner'): ?><a class="<?= $page==='reports.php'?'active':'' ?>" href="reports.php">▥ <span>Laporan Penjualan</span></a><?php endif; ?>
</nav><div class="sidebar-bottom"><div class="user-chip"><span class="avatar"><?= e(strtoupper(substr($_SESSION['user']['name'],0,1))) ?></span><span><b><?= e($_SESSION['user']['name']) ?></b><small><?= e(ucfirst($_SESSION['user']['role'])) ?></small></span></div><a class="logout" href="logout.php">↪ Keluar</a></div></aside>
<main class="main"><header class="topbar"><div><span class="eyebrow">TOKO SEMBAKO MAYA</span><h2><?= e($title ?? 'Dashboard') ?></h2></div><span class="date-pill"><?= date('d M Y') ?></span></header>
