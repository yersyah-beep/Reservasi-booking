<?php 
require '../config/database.php'; 
require '../includes/functions.php'; 

require_admin();
csrf_check();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cap = max(1, (int)($_POST['daily_capacity'] ?? 100));
    
    foreach ([
        'daily_capacity' => $cap, 
        'opening_time' => $_POST['opening_time'] ?? '08:00', 
        'closing_time' => $_POST['closing_time'] ?? '17:00'
    ] as $k => $v) {
        $s = $pdo->prepare('INSERT INTO reservation_settings(setting_name, setting_value) VALUES(?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        $s->execute([$k, (string)$v]);
    }

    $d = $_POST['blocked_date'] ?? '';
    if ($d !== '') {
        $s = $pdo->prepare('INSERT IGNORE INTO blocked_dates(blocked_date, reason) VALUES(?, ?)');
        $s->execute([$d, trim($_POST['reason'] ?? '')]);
    }

    if (!empty($_POST['remove_date'])) {
        $s = $pdo->prepare('DELETE FROM blocked_dates WHERE id = ?');
        $s->execute([(int)$_POST['remove_date']]);
    }

    flash('Pengaturan reservasi disimpan.');
    redirect('reservation-settings.php');
}

$settings = $pdo->query('SELECT setting_name, setting_value FROM reservation_settings')->fetchAll(PDO::FETCH_KEY_PAIR);
$blocked = $pdo->query('SELECT * FROM blocked_dates ORDER BY blocked_date')->fetchAll();

$pageTitle = 'Pengaturan Kuota'; 
include '../includes/admin_header.php'; 

show_flash(); 
?>

<!-- Page Heading -->
<h2>Pengaturan Reservasi</h2>

<!-- Settings Form Card -->
<form method="post" class="card p-4 mb-4">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    
    <label class="form-label">Kapasitas maksimal per hari</label>
    <input class="form-control mb-2" type="number" min="1" name="daily_capacity" value="<?= e($settings['daily_capacity'] ?? '100') ?>">
    
    <label class="form-label">Jam buka</label>
    <input class="form-control mb-2" type="time" name="opening_time" value="<?= e($settings['opening_time'] ?? '08:00') ?>">
    
    <label class="form-label">Jam tutup</label>
    <input class="form-control mb-3" type="time" name="closing_time" value="<?= e($settings['closing_time'] ?? '17:00') ?>">
    
    <h5 class="mt-3">Tutup tanggal tertentu</h5>
    
    <label class="form-label">Tanggal</label>
    <input class="form-control mb-2" type="date" name="blocked_date">
    
    <label class="form-label">Alasan (opsional)</label>
    <input class="form-control mb-3" name="reason" placeholder="Contoh: Libur Hari Raya">
    
    <button class="btn btn-green">Simpan Pengaturan</button>
</form>

<!-- Blocked Dates List Card -->
<div class="card p-3">
    <h5>Tanggal ditutup</h5>
    
    <?php foreach ($blocked as $b): ?>
        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
            <span><?= e($b['blocked_date']) ?> — <?= e($b['reason']) ?></span>
            
            <form method="post" class="d-inline">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="remove_date" value="<?= $b['id'] ?>">
                <button class="btn btn-sm btn-outline-danger">Buka</button>
            </form>
        </div>
    <?php endforeach; ?>

    <?php if (!$blocked): ?>
        <p class="text-secondary small mb-0 py-2">Belum ada tanggal yang ditutup.</p>
    <?php endif; ?>
</div>

<?php 
include '../includes/admin_footer.php'; 
?>