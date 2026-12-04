<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_start();
}
function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $url): never { header("Location: {$url}"); exit; }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_check(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(419); exit('Token keamanan tidak valid. Muat ulang halaman dan coba lagi.');
        }
    }
}
function is_admin(): bool { return isset($_SESSION['admin_id']); }
function require_admin(): void { if (!is_admin()) redirect('login.php'); }
function flash(string $message, string $type='success'): void { $_SESSION['flash'] = [$message, $type]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        [$m,$t] = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert alert-'.e($t).'">'.e($m).'</div>';
    }
}
function setting(PDO $pdo, string $key, string $default=''): string {
    $s=$pdo->prepare('SELECT setting_value FROM website_settings WHERE setting_key=?');
    $s->execute([$key]); $v=$s->fetchColumn(); return $v === false ? $default : (string)$v;
}
function upload_image(string $field, string $folder='uploads'): ?string {
    if (empty($_FILES[$field]['name'])) return null;
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Upload gambar gagal.');
    if ($_FILES[$field]['size'] > 3*1024*1024) throw new RuntimeException('Ukuran gambar maksimal 3 MB.');
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES[$field]['tmp_name']);
    $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if (!isset($allowed[$mime])) throw new RuntimeException('Format gambar harus JPG, PNG, atau WEBP.');
    if (!is_dir(__DIR__.'/../'.$folder)) mkdir(__DIR__.'/../'.$folder, 0775, true);
    $name = bin2hex(random_bytes(12)).'.'.$allowed[$mime];
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], __DIR__.'/../'.$folder.'/'.$name)) throw new RuntimeException('Tidak dapat menyimpan gambar.');
    return $folder.'/'.$name;
}
