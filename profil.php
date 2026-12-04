<?php 
require 'config/database.php'; 
require 'includes/functions.php'; 

$pageTitle = 'Profil Desa | Desa Wisata Ciderum'; 
include 'includes/header.php'; 
?>

<!-- Hero Section -->
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Mengenal Ciderum</span>
        <h1>Cerita dan identitas desa</h1>
        <p>Kenali informasi, sejarah, visi, dan misi Desa Wisata Ciderum.</p>
    </div>
</section>

<!-- Profile Content Section -->
<section class="section-pad">
    <div class="container">
        <div class="row g-5">
            <!-- History Section -->
            <div class="col-lg-7">
                <h2 class="mt-2 mb-3">Sejarah Desa Wisata Ciderum</h2>
                <p class="text-secondary"><?= nl2br(e(setting($pdo, 'history'))) ?></p>
            </div>

            <!-- History Image -->
            <div class="col-lg-5">
                <img src="../assets/img/Aboutt.jpg" style="flex:1; width: 100%; height: auto; border-radius: 8px; ">
            </div>

            <!-- Vision Card -->
            <div class="col-md-6">
                <div class="data-card p-4">
                    <div class="icon-tile">
                        <i class="fa-solid fa-eye"></i>
                    </div>
                    <h4>Visi</h4>
                    <p class="text-secondary mb-0"><?= nl2br(e(setting($pdo, 'vision'))) ?></p>
                </div>
            </div>

            <!-- Mission Card -->
            <div class="col-md-6">
                <div class="data-card p-4">
                    <div class="icon-tile">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>
                    <h4>Misi</h4>
                    <p class="text-secondary mb-0"><?= nl2br(e(setting($pdo, 'mission'))) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 
include 'includes/footer.php'; 
?>