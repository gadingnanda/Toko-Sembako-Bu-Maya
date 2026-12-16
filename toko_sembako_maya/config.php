<?php
declare(strict_types=1);
session_start();

$host = 'localhost';
$db   = 'toko_sembako_maya';
$user = 'root';
$pass = ''; // Sesuaikan dengan password MySQL di komputer Anda.

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    exit('Koneksi database gagal. Periksa konfigurasi config.php dan database MySQL.');
}

function e(string|int|float|null $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function rupiah(float|int|string $value): string {
    return 'Rp ' . number_format((float)$value, 0, ',', '.');
}
