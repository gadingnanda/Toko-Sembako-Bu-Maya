<?php
require_once __DIR__ . '/config.php';
if (!empty($_SESSION['user'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id,name,username,password,role FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $account = $stmt->fetch();
    if ($account && password_verify($password, $account['password'])) {
        session_regenerate_id(true);
        unset($account['password']);
        $_SESSION['user'] = $account;
        header('Location: index.php'); exit;
    }
    $error = 'Username atau password tidak sesuai.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | Toko Sembako Maya</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page"><main class="login-card"><div class="brand-mark">M</div><p class="eyebrow">SISTEM INFORMASI TOKO</p><h1>Toko Sembako Maya</h1><p class="muted">Masuk untuk mengelola penjualan dan persediaan.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><label>Username</label><input name="username" required autofocus placeholder="Masukkan username"><label>Password</label><input type="password" name="password" required placeholder="Masukkan password"><button class="btn full">Masuk</button></form>
<p class="hint">Prototype Sistem Informasi · Kelompok 2</p></main></body></html>
