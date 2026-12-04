<?php 
require 'includes/functions.php'; 

$code = $_SESSION['booking_success'] ?? null; 
unset($_SESSION['booking_success']); 

$pageTitle = 'Reservasi Berhasil'; 
include 'includes/header.php'; 
?>

<!-- Success Content Section -->
<section class="section-pad">
    <div class="container text-center">
        <i class="fa-solid fa-circle-check text-success display-1"></i>
        <h1 class="mt-3">Reservasi berhasil dikirim</h1>
        
        <?php if ($code): ?>
            <p>Kode booking Anda:</p>
            <h2 class="text-success"><?= e($code) ?></h2>
            <p>Simpan kode ini untuk mengecek status reservasi.</p>
            <a class="btn btn-green" href="cek-reservasi.php">Cek Reservasi</a>
        <?php else: ?>
            <p>Tidak ada kode booking pada sesi ini.</p>
        <?php endif; ?>
    </div>
</section>

<?php 
include 'includes/footer.php'; 
?>