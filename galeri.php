<?php 
require 'config/database.php'; 
require 'includes/functions.php'; 

$pageTitle = 'Galeri | Desa Wisata Ciderum'; 
$rows = $pdo->query('SELECT * FROM galleries ORDER BY id DESC')->fetchAll(); 

include 'includes/header.php'; 
?>

<!-- Hero Section -->
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Potret Ciderum</span>
        <h1>Galeri perjalanan</h1>
        <p>Dokumentasi foto dan kegiatan yang dibagikan oleh pengelola Desa Wisata Ciderum.</p>
    </div>
</section>

<!-- Gallery Content Section -->
<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <?php foreach($rows as $r): ?>
                <div class="col-sm-6 col-lg-4">
                    <article class="gallery-card">
                        <div class="gallery-wrap">
                            <img
                                class="gallery-img"
                                src="<?= e($r['image']) ?>"
                                alt="<?= e($r['title']) ?>"
                                loading="lazy"
                            >
                        </div>
                        <div class="gallery-card-content">
                            <h2><?= e($r['title']) ?></h2>
                            <?php if (!empty($r['caption'])): ?>
                                <p><?= e($r['caption']) ?></p>
                            <?php endif; ?>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>

            <?php if(!$rows): ?>
                <div class="col-12">
                    <div class="empty-state">
                        <i class="fa-regular fa-images d-block"></i>
                        <strong>Galeri masih kosong</strong>
                        <div>Foto yang diunggah pengelola akan muncul di halaman ini.</div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php 
include 'includes/footer.php'; 
?>