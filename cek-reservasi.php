<?php 
require 'config/database.php'; 
require 'includes/functions.php'; 

$row = null; 
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['booking_code'] ?? ''); 
    $s = $pdo->prepare('SELECT r.*, p.name package_name FROM reservations r LEFT JOIN tour_packages p ON p.id = r.package_id WHERE booking_code = ?'); 
    $s->execute([$code]); 
    $row = $s->fetch(); 
    
    if (!$row) {
        $error = 'Kode booking tidak ditemukan.';
    }
}

$pageTitle = 'Cek Reservasi | Desa Wisata Ciderum'; 
include 'includes/header.php'; 
?>

<!-- Hero Section -->
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Informasi reservasi</span>
        <h1>Cek status booking</h1>
        <p>Masukkan kode booking untuk melihat detail dan status reservasi Anda.</p>
    </div>
</section>

<!-- Main Content Section -->
<section class="section-pad soft">
    <div class="container">
        <div class="form-card bg-white">
            <h2>Cari reservasi Anda</h2>
            <p class="text-secondary small">Gunakan kode booking yang diterima setelah mengirim formulir reservasi.</p>
            
            <form method="post" class="d-flex gap-2">
                <input name="booking_code" required class="form-control" placeholder="Masukkan kode booking">
                <button class="btn btn-green">Cek</button>
            </form>

            <?php if ($error): ?>
                <div class="alert alert-danger mt-3"><?= e($error) ?></div>
            <?php endif; ?>

            <?php if ($row): ?>
                <div class="mt-4">
                    <h4><?= e($row['full_name']) ?></h4>
                    <p>Kode: <strong><?= e($row['booking_code']) ?></strong></p>
                    <p>Tanggal: <?= e($row['visit_date']) ?> · <?= (int)$row['visitor_count'] ?> pengunjung</p>
                    <p>Paket: <?= e($row['package_name'] ?? 'Tidak memilih paket') ?></p>
                    <p>Status: <span class="badge text-bg-info"><?= e($row['status']) ?></span></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php 
include 'includes/footer.php'; 
?>