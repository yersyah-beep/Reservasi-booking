<?php
declare(strict_types=1);

$host = '127.0.0.1';
$db   = 'desa_wisata_ciderum';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    $detail = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    exit(
        '<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">' .
        '<title>Koneksi Database Gagal</title><body style="font:16px/1.6 Arial,sans-serif;background:#f3f5ef;padding:32px;color:#24352b">' .
        '<main style="max-width:680px;margin:40px auto;background:white;padding:28px;border-radius:14px">' .
        '<h2>Koneksi database gagal</h2><p>Pastikan MySQL Laragon berjalan, database <b>' . htmlspecialchars($db, ENT_QUOTES, 'UTF-8') .
        '</b> sudah dibuat dan diimpor, lalu periksa host, username, dan password di <code>config/database.php</code>.</p>' .
        '<p><b>Detail error:</b><br><code>' . $detail . '</code></p></main></body></html>'
    );
}
