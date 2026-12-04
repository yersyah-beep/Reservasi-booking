<?php 
require 'config/database.php'; 
require 'includes/functions.php'; 

$pageTitle = 'Kontak | Desa Wisata Ciderum'; 
include 'includes/header.php'; 
?>

<!-- Hero Section -->
<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Kami siap membantu</span>
        <h1>Hubungi pengelola</h1>
        <p>Gunakan informasi kontak berikut untuk bertanya atau merencanakan kunjungan ke Desa Wisata Ciderum.</p>
    </div>
</section>

<!-- Contact Content Section -->
<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <!-- Address Card -->
            <div class="col-md-4">
                <div class="data-card p-4">
                    <div class="icon-tile">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <h5>Alamat</h5>
                    <p class="text-secondary mb-0"><?= e(setting($pdo, 'address', 'Alamat belum tersedia.')) ?></p>
                </div>
            </div>

            <!-- WhatsApp Card -->
            <div class="col-md-4">
                <div class="data-card p-4">
                    <div class="icon-tile">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <h5>WhatsApp</h5>
                    <p class="text-secondary mb-0"><?= e(setting($pdo, 'whatsapp', 'Belum tersedia.')) ?></p>
                </div>
            </div>

            <!-- Email Card -->
            <div class="col-md-4">
                <div class="data-card p-4">
                    <div class="icon-tile">
                        <i class="fa-regular fa-envelope"></i>
                    </div>
                    <h5>Email</h5>
                    <p class="text-secondary mb-0"><?= e(setting($pdo, 'email', 'Belum tersedia.')) ?></p>
                </div>
            </div>

            <!-- Call to Action Panel -->
            <div class="col-12">
                <div class="quote-panel d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div>
                        <h3 class="mb-1">Ingin berkunjung ke Ciderum?</h3>
                        <p class="mb-0">Mulai dengan mengirim reservasi kunjungan.</p>
                    </div>
                    <div>
                        <a href="https://maps.app.goo.gl/mdhvorSS4AF8M4BV9" target="_blank" rel="noopener" class="btn btn-outline-light-custom me-2">
                            Buka Maps
                        </a>
                        <a href="reservasi.php" class="btn btn-primary-green">
                            Reservasi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 
include 'includes/footer.php'; 
?>