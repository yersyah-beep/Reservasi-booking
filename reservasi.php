<?php 
require 'config/database.php'; 
require 'includes/functions.php'; 

csrf_check();

$packages = $pdo->query('SELECT id, name FROM tour_packages ORDER BY name')->fetchAll(); 
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = trim($_POST['full_name'] ?? ''); 
        $wa = trim($_POST['whatsapp'] ?? ''); 
        $email = trim($_POST['email'] ?? '');
        $date = $_POST['visit_date'] ?? ''; 
        $count = filter_var($_POST['visitor_count'] ?? 0, FILTER_VALIDATE_INT);
        $pid = ($_POST['package_id'] ?? '') !== '' ? (int)$_POST['package_id'] : null; 
        $notes = trim($_POST['notes'] ?? '');

        if ($name === '' || $wa === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$count || $count < 1 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            throw new RuntimeException('Lengkapi data dengan benar.');
        }

        if ($date < date('Y-m-d')) {
            throw new RuntimeException('Tanggal kunjungan tidak boleh di masa lalu.');
        }

        $pdo->beginTransaction();

        $lock = $pdo->query("SELECT setting_value FROM reservation_settings WHERE setting_name='daily_capacity' FOR UPDATE")->fetchColumn();
        $capacity = (int)($lock ?: 100);

        $blocked = $pdo->prepare('SELECT id FROM blocked_dates WHERE blocked_date=? FOR UPDATE'); 
        $blocked->execute([$date]);
        
        if ($blocked->fetch()) {
            throw new RuntimeException('Tanggal tersebut ditutup untuk reservasi.');
        }

        $sum = $pdo->prepare("SELECT COALESCE(SUM(visitor_count), 0) FROM reservations WHERE visit_date=? AND status IN ('Pending', 'Disetujui')"); 
        $sum->execute([$date]); 
        $used = (int)$sum->fetchColumn();

        if ($used + $count > $capacity) {
            throw new RuntimeException('Kuota tidak mencukupi. Sisa kuota: ' . max(0, $capacity - $used) . ' pengunjung.');
        }

        $code = 'CDR' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));
        
        $ins = $pdo->prepare('INSERT INTO reservations(booking_code, full_name, whatsapp, email, visit_date, visitor_count, package_id, notes) VALUES(?, ?, ?, ?, ?, ?, ?, ?)');
        $ins->execute([$code, $name, $wa, $email, $date, $count, $pid, $notes]); 
        
        $pdo->commit();
        
        $_SESSION['booking_success'] = $code; 
        redirect('reservasi-berhasil.php');

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        } 
        $error = $e instanceof PDOException ? 'Terjadi kesalahan saat menyimpan reservasi.' : $e->getMessage(); 
    }
}

$pageTitle = 'Reservasi | Desa Wisata Ciderum'; 
include 'includes/header.php'; 
?>

<!-- Hero Section -->
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Rencanakan perjalanan</span>
        <h1>Reservasi kunjungan</h1>
        <p>Isi detail kunjungan Anda. Sistem akan memeriksa kuota sebelum reservasi disimpan.</p>
    </div>
</section>

<!-- Reservation Content Section -->
<section class="section-pad soft">
    <div class="container">
        <div class="form-card bg-white">
            <span class="eyebrow">Formulir pengunjung</span>
            <h2 class="mb-2">Data reservasi</h2>
            <p class="text-secondary small mb-4">Kolom bertanda wajib harus diisi. Paket wisata bersifat opsional.</p>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" data-loading>
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama lengkap</label>
                        <input required name="full_name" class="form-control">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input required name="whatsapp" class="form-control">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input required type="email" name="email" class="form-control">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Tanggal kunjungan</label>
                        <input required type="date" min="<?= date('Y-m-d') ?>" name="visit_date" class="form-control">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Jumlah pengunjung</label>
                        <input required type="number" min="1" name="visitor_count" class="form-control">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Paket wisata (opsional)</label>
                        <select name="package_id" class="form-select">
                            <option value="">Tanpa paket</option>
                            <?php foreach ($packages as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= ((int)($_GET['package'] ?? 0) === (int)$p['id']) ? 'selected' : '' ?>>
                                    <?= e($p['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-12">
                        <label class="form-label">Catatan tambahan</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-green btn-lg mt-4">
                    Kirim Reservasi <i class="fa-solid fa-arrow-right ms-2"></i>
                </button>
            </form>
        </div>
    </div>
</section>

<?php 
include 'includes/footer.php'; 
?>