<?php
$pageTitle = $pageTitle ?? 'Admin';
$current = basename($_SERVER['PHP_SELF']);
$typeQuery = $_GET['type'] ?? '';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Admin Ciderum</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin-body">

    <nav class="navbar admin-topbar">
        <div class="container-fluid px-4">
            <a class="navbar-brand admin-brand" href="index.php">
                <img src="../assets/img/LOGO.png" style="width: 60px; height: 60px; object-fit: contain; display: block; transform: translateY(5px);">
                CIDERUM <small>/ ADMIN</small>
            </a>

            <div class="admin-topbar-actions">
                <a href="../index.php" target="_blank" rel="noopener noreferrer">
                    <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>Lihat website
                </a>
                <span class="d-none d-sm-inline opacity-50">|</span>
                <span class="admin-user">
                    <i class="fa-regular fa-user me-1"></i><?= e($_SESSION['admin_username'] ?? 'Admin') ?>
                </span>
                <a class="btn btn-sm btn-outline-light rounded-pill admin-logout" href="logout.php">Keluar</a>
            </div>
        </div>
    </nav>

    <div class="admin-layout">
        <aside class="admin-side" aria-label="Navigasi admin">
            <div class="side-label">Menu utama</div>

            <a class="<?= $current === 'index.php' ? 'active' : '' ?>" href="index.php">
                <i class="fa-solid fa-chart-pie"></i><span>Dashboard</span>
            </a>

            <a class="<?= $current === 'reservations.php' ? 'active' : '' ?>" href="reservations.php">
                <i class="fa-regular fa-calendar-check"></i><span>Reservasi</span>
            </a>

            <div class="side-label">Konten website</div>

            <a class="<?= ($current === 'manage.php' && $typeQuery === 'destinations') ? 'active' : '' ?>" href="manage.php?type=destinations">
                <i class="fa-solid fa-mountain-sun"></i><span>Destinasi</span>
            </a>

            <a class="<?= ($current === 'manage.php' && $typeQuery === 'tour_packages') ? 'active' : '' ?>" href="manage.php?type=tour_packages">
                <i class="fa-solid fa-route"></i><span>Paket Wisata</span>
            </a>

            <a class="<?= ($current === 'manage.php' && $typeQuery === 'galleries') ? 'active' : '' ?>" href="manage.php?type=galleries">
                <i class="fa-regular fa-images"></i><span>Galeri</span>
            </a>

            <a class="<?= $current === 'settings.php' ? 'active' : '' ?>" href="settings.php">
                <i class="fa-solid fa-sliders"></i><span>Profil &amp; Kontak</span>
            </a>

            <div class="side-label">Pengaturan</div>

            <a class="<?= $current === 'reservation-settings.php' ? 'active' : '' ?>" href="reservation-settings.php">
                <i class="fa-solid fa-calendar-days"></i><span>Pengaturan Kuota</span>
            </a>
        </aside>

        <main class="admin-main">
            <div class="admin-content">
