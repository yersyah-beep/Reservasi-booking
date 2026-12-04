<?php
require 'config/database.php';
require 'includes/functions.php';

$pageTitle = 'Destinasi Wisata | Desa Wisata Ciderum';
$rows = $pdo->query('SELECT * FROM destinations ORDER BY id DESC')->fetchAll();

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Jelajahi Ciderum</span>
        <h1>Destinasi Wisata</h1>
        <p>Temukan tempat dan pengalaman wisata yang tersedia. Informasi berikut dikelola oleh pengelola desa wisata.</p>
    </div>
</section>

<!-- Destinations Content Section -->
<section class="destination-section">
    <div class="container">
        <?php if ($rows): ?>
            <div class="destination-list">
                <?php foreach ($rows as $r): ?>
                    <article class="destination-card">
                        <div class="destination-card-image">
                            <?php if (!empty($r['image'])): ?>
                                <img
                                    src="<?= e($r['image']) ?>"
                                    alt="<?= e($r['name']) ?>"
                                    loading="lazy"
                                >
                            <?php else: ?>
                                <div class="destination-image-placeholder" role="img" aria-label="Gambar destinasi belum tersedia">
                                    <i class="fa-solid fa-mountain-sun" aria-hidden="true"></i>
                                    <span>Gambar belum tersedia</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="destination-card-content">
                            <span class="mini-label">Destinasi Wisata</span>
                            <h2><?= e($r['name']) ?></h2>

                            <?php if (!empty($r['description'])): ?>
                                <p class="destination-description"><?= nl2br(e($r['description'])) ?></p>
                            <?php endif; ?>

                            <?php if (!empty($r['facilities'])): ?>
                                <div class="destination-facilities">
                                    <strong><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Fasilitas</strong>
                                    <p><?= nl2br(e($r['facilities'])) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fa-solid fa-mountain-sun d-block" aria-hidden="true"></i>
                <strong>Belum ada destinasi</strong>
                <div>Destinasi yang ditambahkan pengelola akan ditampilkan di sini.</div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
include 'includes/footer.php';
?>
