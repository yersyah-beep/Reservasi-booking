<?php 
require '../config/database.php'; 
require '../includes/functions.php'; 

require_admin();
csrf_check();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? '';
    
    if (in_array($status, ['Pending', 'Disetujui', 'Ditolak', 'Dibatalkan'], true)) {
        $s = $pdo->prepare('UPDATE reservations SET status = ? WHERE id = ?');
        $s->execute([$status, $id]);
        flash('Status reservasi diperbarui.');
    }
    
    redirect('reservations.php');
}

$q = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM reservations WHERE full_name LIKE ? OR booking_code LIKE ? ORDER BY created_at DESC';
$s = $pdo->prepare($sql);
$s->execute(["%$q%", "%$q%"]);
$rows = $s->fetchAll();

$pageTitle = 'Reservasi'; 
include '../includes/admin_header.php'; 

show_flash(); 
?>

<!-- Page Heading -->
<h2>Manajemen Reservasi</h2>

<!-- Search Form -->
<form class="my-3">
    <input class="form-control" name="q" placeholder="Cari nama atau kode booking" value="<?= e($q) ?>">
</form>

<!-- Reservations Table Card -->
<div class="table-responsive card p-3">
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pengunjung</th>
                <th>Kontak</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Ubah status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td class="fw-bold"><?= e($r['booking_code']) ?></td>
                    <td><?= e($r['full_name']) ?></td>
                    <td><?= e($r['whatsapp']) ?></td>
                    <td><?= e($r['visit_date']) ?></td>
                    <td><?= $r['visitor_count'] ?> orang</td>
                    <td><span class="status-pill"><?= e($r['status']) ?></span></td>
                    <td>
                        <form method="post" class="d-flex gap-1">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>">
                            
                            <select class="form-select form-select-sm" name="status">
                                <?php foreach (['Pending', 'Disetujui', 'Ditolak', 'Dibatalkan'] as $st): ?>
                                    <option <?= $st === $r['status'] ? 'selected' : '' ?>><?= $st ?></option>
                                <?php endforeach; ?>
                            </select>
                            
                            <button class="btn btn-sm btn-green">Simpan</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (!$rows): ?>
                <tr>
                    <td colspan="7" class="text-center text-secondary py-4">Belum ada data reservasi yang ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php 
include '../includes/admin_footer.php'; 
?>