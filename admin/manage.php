<?php 
require '../config/database.php'; 
require '../includes/functions.php'; 

require_admin();
csrf_check();

$types = [
    'destinations' => ['Destinasi', 'name', 'description', 'facilities', 'image'],
    'tour_packages' => ['Paket Wisata', 'name', 'description', 'facilities', 'price'],
    'galleries' => ['Galeri', 'title', 'caption', 'image']
];

$type = $_GET['type'] ?? 'destinations'; 

if (!isset($types[$type])) {
    exit('Tipe data tidak dikenal.');
} 

[$label, $f1, $f2, $f3] = $types[$type];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';
        $id = (int)($_POST['id'] ?? 0);

        if ($action === 'delete') {
            $s = $pdo->prepare("DELETE FROM `$type` WHERE id = ?");
            $s->execute([$id]);
        } else {
            $a = trim($_POST[$f1] ?? ''); 
            $b = trim($_POST[$f2] ?? ''); 
            $c = trim($_POST[$f3] ?? ''); 
            $image = upload_image('image');

            if ($type === 'destinations') {
                if ($id) {
                    $sql = 'UPDATE destinations SET name = ?, description = ?, facilities = ?, image = COALESCE(?, image) WHERE id = ?';
                    $pdo->prepare($sql)->execute([$a, $b, $c, $image, $id]);
                } else {
                    $pdo->prepare('INSERT INTO destinations(name, description, facilities, image) VALUES(?, ?, ?, ?)')->execute([$a, $b, $c, $image]);
                }
            } elseif ($type === 'tour_packages') { 
                $price = (float)($_POST['price'] ?? 0);
                
                if ($id) {
                    $pdo->prepare('UPDATE tour_packages SET name = ?, description = ?, facilities = ?, price = ? WHERE id = ?')->execute([$a, $b, $c, $price, $id]);
                } else {
                    $pdo->prepare('INSERT INTO tour_packages(name, description, facilities, price) VALUES(?, ?, ?, ?)')->execute([$a, $b, $c, $price]);
                }
            } else {
                if (!$id && !$image) {
                    throw new RuntimeException('Gambar wajib untuk galeri.');
                }
                
                if ($id) {
                    $pdo->prepare('UPDATE galleries SET title = ?, caption = ?, image = COALESCE(?, image) WHERE id = ?')->execute([$a, $b, $image, $id]);
                } else {
                    $pdo->prepare('INSERT INTO galleries(title, caption, image) VALUES(?, ?, ?)')->execute([$a, $b, $image]);
                }
            }
        }
        
        flash('Data berhasil disimpan.');
    } catch (Throwable $e) {
        flash($e->getMessage(), 'danger');
    }
    
    redirect('manage.php?type=' . $type);
}

$edit = null; 
if (isset($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM `$type` WHERE id = ?");
    $s->execute([(int)$_GET['edit']]);
    $edit = $s->fetch();
}

$rows = $pdo->query("SELECT * FROM `$type` ORDER BY id DESC")->fetchAll();
$pageTitle = $label; 

include '../includes/admin_header.php'; 
show_flash(); 
?>

<!-- Management Header -->
<h2>Manajemen <?= $label ?></h2>

<!-- Form Card Section -->
<div class="card p-3 my-3">
    <h5><?= $edit ? 'Edit' : 'Tambah' ?> <?= $label ?></h5>
    
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">
        <input type="hidden" name="action" value="save">
        
        <label class="form-label"><?= $f1 ?></label>
        <input class="form-control mb-2" name="<?= $f1 ?>" required value="<?= e($edit[$f1] ?? '') ?>">
        
        <label class="form-label"><?= $f2 ?></label>
        <textarea class="form-control mb-2" name="<?= $f2 ?>"><?= e($edit[$f2] ?? '') ?></textarea>
        
        <?php if ($type !== 'galleries'): ?>
            <label class="form-label"><?= $f3 ?></label>
            <textarea class="form-control mb-2" name="<?= $f3 ?>"><?= e($edit[$f3] ?? '') ?></textarea>
        <?php endif; ?>

        <?php if ($type === 'tour_packages'): ?>
            <label class="form-label">Harga</label>
            <input class="form-control mb-2" type="number" min="0" name="price" value="<?= e((string)($edit['price'] ?? 0)) ?>">
        <?php endif; ?>

        <?php if (in_array($type, ['destinations', 'galleries'])): ?>
            <label class="form-label">Gambar (JPG/PNG/WEBP, maks 3MB)</label>
            <input class="form-control mb-3" type="file" name="image" accept="image/jpeg,image/png,image/webp">
        <?php endif; ?>

        <button class="btn btn-green">Simpan</button>
        
        <?php if ($edit): ?>
            <a class="btn btn-secondary" href="manage.php?type=<?= $type ?>">Batal</a>
        <?php endif; ?>
    </form>
</div>

<!-- Data Table Card Section -->
<div class="card p-3">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?= $r['id'] ?></td>
                        <td><?= e($r[$f1]) ?></td>
                        <td>
                            <a class="btn btn-sm btn-outline-success" href="?type=<?= $type ?>&edit=<?= $r['id'] ?>">Edit</a> 
                            
                            <form class="d-inline" method="post" onsubmit="return confirm('Hapus data ini?')">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <input type="hidden" name="action" value="delete">
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
include '../includes/admin_footer.php'; 
?>