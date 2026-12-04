<?php 
require '../config/database.php'; 
require '../includes/functions.php'; 

csrf_check();

if (is_admin()) {
    redirect('index.php');
} 

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = $pdo->prepare('SELECT * FROM admins WHERE username = ?'); 
    $s->execute([trim($_POST['username'] ?? '')]); 
    $a = $s->fetch(); 
    
    if ($a && password_verify($_POST['password'] ?? '', $a['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $a['id'];
        $_SESSION['admin_username'] = $a['username'];
        redirect('index.php');
    } 
    
    $error = 'Username atau password salah.';
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | Desa Wisata Ciderum</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="admin-login">
    <div class="admin-login-card">
        <div class="admin-login-logo mb-4">
            <img src="../assets/img/LOGO.png" style="width: 60px; height: 60px; object-fit: contain; display: block; transform: translateY(5px);">
        </div>
        
        <span class="mini-label">Area pengelola</span>
        <h2 class="mt-2 mb-2">Selamat datang kembali.</h2>
        <p class="text-secondary small mb-4">Masuk untuk mengelola konten dan reservasi website Desa Wisata Ciderum.</p>

        <?php if ($error): ?>
            <div class="alert alert-danger small"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" data-loading>
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            
            <label class="form-label">Username</label>
            <input class="form-control mb-3" name="username" autocomplete="username" required placeholder="Masukkan username">
            
            <label class="form-label">Password</label>
            <input class="form-control mb-4" type="password" name="password" autocomplete="current-password" required placeholder="Masukkan password">
            
            <button type="submit" class="btn btn-green w-100 py-3">
                Masuk ke Dashboard <i class="fa-solid fa-arrow-right ms-2"></i>
            </button>
        </form>

        <div class="border-top mt-4 pt-3">
            <a href="../index.php" class="small text-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke website
            </a>
        </div>
    </div>
</body>
</html>