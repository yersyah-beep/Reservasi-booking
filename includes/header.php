<?php $pageTitle = $pageTitle ?? 'Desa Wisata Ciderum'; ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#183f32">
    <meta name="description" content="Jelajahi pengalaman wisata alam dan pedesaan di Desa Wisata Ciderum.">
    <title><?= e($pageTitle) ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css?v=20261116" rel="stylesheet">
    <link href="assets/css/styles.css?v=20261117" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top">
        <div class="container">
            <!-- Brand / Logo -->
        <a class="navbar-brand brand-lockup d-flex align-items-center gap-2" href="index.php">
    <!-- Pembungkus diberi tinggi tetap (fixed height) agar navbar tidak ikut meregang -->
    <span class="d-inline-block" style="height: 40px; margin-left: -17px;">
        <img src="assets/img/logo.png" alt="Logo Desa Wisata Ciderum" style="height: 80px; width: auto; object-fit: contain; position: relative; top: -10px;">
    </span>
    <span>
        DESA WISATA <b>CIDERUM</b>
        <small>BOGOR · JAWA BARAT</small>
    </span>
</a>

            <!-- Navbar Toggler -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Menu -->
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="profil.php">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="destinasi.php">Destinasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="paket.php">Paket Wisata</a></li>
                    <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="cek-reservasi.php">Cek Reservasi</a></li>
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link nav-admin" href="admin/login.php"><i class="fa-solid fa-lock me-1"></i> Login Admin</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-nav-cta" href="reservasi.php">Reservasi <i class="fa-solid fa-arrow-right ms-1"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main>