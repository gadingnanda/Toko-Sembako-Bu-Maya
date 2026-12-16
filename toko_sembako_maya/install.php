<?php
require_once __DIR__ . '/config.php';
$count = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
if ($count === 0) {
    $stmt = $pdo->prepare("INSERT INTO users (name,username,password,role) VALUES (?,?,?,?)");
    $stmt->execute(['Pemilik Toko', 'admin', password_hash('admin123', PASSWORD_DEFAULT), 'owner']);
    $stmt->execute(['Kasir Toko', 'kasir', password_hash('kasir123', PASSWORD_DEFAULT), 'cashier']);
    $message = 'Akun awal berhasil dibuat.';
} else {
    $message = 'Akun pengguna sudah tersedia. Installer tidak mengubah data.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Instalasi</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page"><main class="login-card"><h1>Instalasi selesai</h1><p><?= e($message) ?></p><p><b>Pemilik:</b> admin / admin123<br><b>Kasir:</b> kasir / kasir123</p><p class="muted">Demi keamanan, hapus file install.php setelah akun awal dibuat dan ganti password akun demo.</p><a class="btn" href="login.php">Ke halaman login</a></main></body></html>
