<?php
require '../config/database.php';
require '../includes/functions.php';

require_admin();

$stats = $pdo->query("SELECT COUNT(*) total, COALESCE(SUM(visitor_count), 0) visitors, SUM(status='Pending') pending, SUM(status='Disetujui') approved, SUM(status='Ditolak') rejected FROM reservations")->fetch();
$latest = $pdo->query('SELECT * FROM reservations ORDER BY created_at DESC LIMIT 8')->fetchAll();

$pageTitle = 'Dashboard';
include '../includes/admin_header.php';

show_flash();
?>

<div class="admin-page-heading">
    <div>
        <span class="mini-label">Ringkasan pengelolaan</span>
        <h2>Dashboard</h2>
        <p>Pantau aktivitas website dan reservasi pengunjung.</p>
    </div>
    <a href="../index.php" target="_blank" rel="noopener noreferrer" class="btn btn-green">
        <i class="fa-solid fa-arrow-up-right-from-square me-2"></i>Lihat website
    </a>
</div>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['Total reservasi', 'total', 'fa-calendar-check'],
        ['Total pengunjung', 'visitors', 'fa-users'],
        ['Menunggu', 'pending', 'fa-clock'],
        ['Disetujui', 'approved', 'fa-circle-check'],
        ['Ditolak', 'rejected', 'fa-circle-xmark']
    ];
    foreach ($cards as [$label, $key, $icon]):
    ?>
        <div class="col-6 col-xl">
            <div class="card admin-card stat-card">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <span class="stat-icon"><i class="fa-solid <?= e($icon) ?>"></i></span>
                    <span class="small text-secondary"><?= e($label) ?></span>
                </div>
                <div class="fs-2 fw-bold mt-3"><?= number_format((int)($stats[$key] ?? 0)) ?></div>
                <div class="stat-note">Data keseluruhan</div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card admin-card p-3 p-md-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="mb-1">Reservasi terbaru</h5>
            <p class="small text-secondary mb-0">Aktivitas reservasi pengunjung yang terakhir masuk.</p>
        </div>
        <a href="reservations.php" class="card-link">
            Lihat semua <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Kode booking</th>
                    <th>Nama pengunjung</th>
                    <th>Tanggal kunjungan</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($latest as $r): ?>
                    <tr>
                        <td class="fw-bold"><?= e($r['booking_code']) ?></td>
                        <td><?= e($r['full_name']) ?></td>
                        <td><?= e($r['visit_date']) ?></td>
                        <td><?= (int)$r['visitor_count'] ?> orang</td>
                        <td><span class="status-pill"><?= e($r['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$latest): ?>
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-4">Belum ada reservasi yang masuk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <a class="card admin-card p-3" href="manage.php?type=destinations">
            <div class="icon-tile"><i class="fa-solid fa-mountain-sun"></i></div>
            <h6>Kelola destinasi</h6>
            <span class="small text-secondary">Tambah dan perbarui informasi destinasi.</span>
        </a>
    </div>

    <div class="col-md-4">
        <a class="card admin-card p-3" href="manage.php?type=tour_packages">
            <div class="icon-tile"><i class="fa-solid fa-route"></i></div>
            <h6>Kelola paket wisata</h6>
            <span class="small text-secondary">Atur paket, deskripsi, dan harga.</span>
        </a>
    </div>

    <div class="col-md-4">
        <a class="card admin-card p-3" href="settings.php">
            <div class="icon-tile"><i class="fa-solid fa-sliders"></i></div>
            <h6>Perbarui profil website</h6>
            <span class="small text-secondary">Perbarui sejarah, visi, misi, dan kontak.</span>
        </a>
    </div>
</div>

<?php
include '../includes/admin_footer.php';
?>
