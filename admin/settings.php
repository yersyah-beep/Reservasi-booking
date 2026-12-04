<?php 
require '../config/database.php'; 
require '../includes/functions.php'; 

require_admin();
csrf_check();

$keys = [
    'village_description' => 'Deskripsi',
    'history' => 'Sejarah',
    'vision' => 'Visi',
    'mission' => 'Misi',
    'address' => 'Alamat',
    'whatsapp' => 'WhatsApp',
    'email' => 'Email'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($keys as $k => $label) {
        $s = $pdo->prepare('INSERT INTO website_settings(setting_key, setting_value) VALUES(?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        $s->execute([$k, trim($_POST[$k] ?? '')]);
    }
    
    flash('Profil website diperbarui.');
    redirect('settings.php');
}

$pageTitle = 'Profil Website'; 
include '../includes/admin_header.php'; 

show_flash(); 
?>

<!-- Page Heading -->
<h2>Profil & Kontak Website</h2>

<!-- Settings Form Card -->
<form method="post" class="card p-4">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    
    <?php foreach ($keys as $k => $label): ?>
        <label class="form-label mt-2"><?= $label ?></label>
        
        <?php if (in_array($k, ['village_description', 'history', 'vision', 'mission'], true)): ?>
            <textarea class="form-control" rows="3" name="<?= $k ?>"><?= e(setting($pdo, $k)) ?></textarea>
        <?php else: ?>
            <input class="form-control" name="<?= $k ?>" value="<?= e(setting($pdo, $k)) ?>">
        <?php endif; ?>
    <?php endforeach; ?>
    
    <button class="btn btn-green mt-3">Simpan</button>
</form>

<?php 
include '../includes/admin_footer.php'; 
?>