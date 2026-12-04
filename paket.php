<?php 
require 'config/database.php'; 
require 'includes/functions.php'; 

$pageTitle = 'Paket Wisata | Desa Wisata Ciderum'; 
$rows = $pdo->query('SELECT * FROM tour_packages ORDER BY id DESC')->fetchAll(); 

include 'includes/header.php'; 
?>

<!-- Hero Section -->
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Pilih pengalaman</span>
        <h1>Paket wisata</h1>
        <p>Lihat pilihan paket yang tersedia, detail fasilitas, dan harga sebelum melakukan reservasi.</p>
    </div>
</section>

<!-- Tour Packages Content Section -->
<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <?php foreach($rows as $r): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="feature-card">
                        <div class="card-body">
                            <div class="icon-tile">
                                <i class="fa-solid fa-route"></i>
                            </div>
                            <span class="mini-label">Paket wisata</span>
                            <h4 class="mt-2"><?= e($r['name']) ?></h4>
                            <p><?= nl2br(e($r['description'])) ?></p>
                            
                            <?php if($r['facilities']): ?>
                                <p class="small text-secondary">
                                    <i class="fa-solid fa-check text-success me-1"></i><?= e($r['facilities']) ?>
                                </p>
                            <?php endif; ?>

                            <div class="d-flex align-items-center justify-content-between border-top pt-3 mt-4">
                                <div>
                                    <small class="text-secondary">Harga paket</small>
                                    <div class="fw-bold fs-5">Rp <?= number_format((float)$r['price'], 0, ',', '.') ?></div>
                                </div>
                                <a href="reservasi.php?package=<?= $r['id'] ?>"
                                 class="btn btn-green"
                                 style="position: relative; left: 100px;">
                                 Pilih paket
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>

            <?php if(!$rows): ?>
                <div class="col-12">
                    <div class="empty-state">
                        <i class="fa-solid fa-ticket d-block"></i>
                        <strong>Belum ada paket wisata</strong>
                        <div>Paket akan ditampilkan setelah ditambahkan oleh pengelola.</div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php 
include 'includes/footer.php'; 
?>