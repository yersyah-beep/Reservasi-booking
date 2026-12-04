<?php 
require 'config/database.php'; 
require 'includes/functions.php';

$pageTitle = 'Desa Wisata Ciderum | Jelajahi Keindahan Pedesaan';
$dest = $pdo->query('SELECT * FROM destinations ORDER BY id DESC LIMIT 3')->fetchAll();
$packs = $pdo->query('SELECT * FROM tour_packages ORDER BY id DESC LIMIT 3')->fetchAll();
$gallery = $pdo->query('SELECT * FROM galleries ORDER BY id DESC LIMIT 3')->fetchAll();

include 'includes/header.php'; 
?>


<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <span class="hero-kicker">
                <i class="fa-solid fa-location-dot"></i> BOGOR · JAWA BARAT
            </span>
            <h1>Temukan jeda, 
                <em>rasakan</em> alam.
            </h1>
            <p>Selamat datang di Desa Wisata Ciderum. Ruang untuk menikmati suasana pedesaan, menjelajahi potensi lokal, dan menciptakan cerita perjalanan Anda sendiri.</p>
            <div class="hero-actions">
                <a class="btn btn-primary-green btn-lg" href="destinasi.php">
                    Jelajahi Desa <i class="fa-solid fa-arrow-right ms-2"></i>
                </a>
                <a class="btn btn-outline-light-custom" href="reservasi.php">
                    Rencanakan Kunjungan
                </a>
            </div>
            <div class="hero-meta">
                <span><i class="fa-solid fa-leaf"></i> Nuansa alam</span>
                <span><i class="fa-solid fa-camera"></i> Momen berkesan</span>
                <span><i class="fa-solid fa-map-location-dot"></i> Jelajahi Ciderum</span>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-section">
    <div class="about-container">
        <!-- Kolom Gambar di Kiri -->
        <div class="about-image">
            <img src="assets/img/Aboutt.jpg" alt="Desa Wisata Ciderum" loading="lazy">
        </div>

        <!-- Kolom Teks di Kanan -->
        <div class="about-text">
            <h2>Lebih dekat dengan alam, lebih dekat dengan pengalaman.</h2>
            <p>Kenali profil desa, temukan destinasi, dan susun rencana perjalanan melalui informasi yang tersedia di website ini.</p>
            <a href="profil.php">Kenali Desa Ciderum &rarr;</a>
        </div>
    </div>
</section>

<!-- Destinations Section -->
<section class="section-pad soft">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Tempat untuk dijelajahi</span>
            <h2>Temukan sisi menarik Ciderum</h2>
            <p>Jelajahi destinasi yang telah ditambahkan oleh pengelola desa wisata.</p>
        </div>
        <div class="row g-4">
            <?php foreach($dest as $d): ?>
                <div class="col-md-4">
                    <article class="feature-card">
                        <?php if($d['image']): ?>
                            <img src="<?= e($d['image']) ?>" alt="<?= e($d['name']) ?>" loading="lazy">
                        <?php else: ?>
                            <img src="https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=900&q=80" alt="Pemandangan alam" loading="lazy">
                        <?php endif; ?>
                        <div class="card-body">
                            <span class="mini-label">Destinasi</span>
                            <h5 class="mt-2"><?= e($d['name']) ?></h5>
                            <p><?= e(mb_strimwidth((string)$d['description'], 0, 125, '…')) ?></p>
                            <a class="card-link" href="destinasi.php">
                                Lihat detail <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>

            <?php if(!$dest): ?>
                <div class="col-12">
                    <div class="empty-state">
                        <i class="fa-solid fa-mountain-sun d-block"></i>
                        <strong>Destinasi segera hadir</strong>
                        <div>Informasi destinasi akan muncul setelah dikelola melalui admin.</div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Tour Packages Section -->
<section class="section-pad">
    <div class="container">
        <div class="row align-items-end mb-4">
            <div class="col-md-8 section-heading mb-0">
                <span class="eyebrow">Rencana perjalanan</span>
                <h2>Paket untuk pengalaman Anda</h2>
                <p>Pilih paket wisata yang tersedia dan lanjutkan dengan reservasi.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3">
                <a class="card-link" href="paket.php">
                    Semua paket <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
        <div class="row g-4">
            <?php foreach($packs as $p): ?>
                <div class="col-md-4">
                    <article class="feature-card">
                        <div class="card-body">
                            <div class="icon-tile">
                                <i class="fa-solid fa-route"></i>
                            </div>
                            <span class="mini-label">Paket wisata</span>
                            <h5 class="mt-2"><?= e($p['name']) ?></h5>
                            <p><?= e(mb_strimwidth((string)$p['description'], 0, 125, '…')) ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <strong>Rp <?= number_format((float)$p['price'], 0, ',', '.') ?></strong>
                                <a href="reservasi.php?package=<?= $p['id'] ?>" 
                                class="card-link"  style="position: relative; left: 200px;">
                                    Pilih <i class="fa-solid fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>

            <?php if(!$packs): ?>
                <div class="col-12">
                    <div class="empty-state">
                        <i class="fa-solid fa-ticket d-block"></i>
                        <strong>Paket wisata segera hadir</strong>
                        <div>Silakan cek kembali setelah pengelola menambahkan paket.</div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<?php if($gallery): ?>
<section class="section-pad soft">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">Potret perjalanan</span>
            <h2>Galeri Ciderum</h2>
        </div>
        <div class="row g-3">
            <?php foreach($gallery as $g): ?>
                <div class="col-md-4">
                    <div class="gallery-wrap">
                        <img class="gallery-img" src="<?= e($g['image']) ?>" alt="<?= e($g['title']) ?>" loading="lazy">
                    </div>
                    <h6 class="mt-3"><?= e($g['title']) ?></h6>
                </div>
            <?php endforeach; ?>
        </div>
        <a class="card-link d-inline-block mt-4" href="galeri.php">
            Lihat semua foto <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
    </div>
</section>
<?php endif; ?>

<!-- Call to Action Section -->
<section class="section-pad">
    <div class="container">
        <div class="quote-panel">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="eyebrow">Mulai perjalanan Anda</span>
                    <h2 class="display-6 mt-2">Satu kunjungan, banyak cerita untuk dibawa pulang.</h2>
                    <p class="mb-0">Periksa tanggal kunjungan dan kirim reservasi melalui website.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="reservasi.php" class="btn btn-primary-green btn-lg">
                        Reservasi Sekarang <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 
include 'includes/footer.php'; 
?>