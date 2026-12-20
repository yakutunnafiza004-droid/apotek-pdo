<?php
require '../config/koneksi.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM obat WHERE id_obat = :id");
$stmt->execute([':id' => $id]);
$obat = $stmt->fetch();

if (!$obat) {
    die("Data obat tidak ditemukan.");
}

$kategoriList = $pdo->query("SELECT * FROM kategori_obat ORDER BY nama_kategori ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "UPDATE obat
            SET kode_obat = :kode,
                nama_obat = :nama,
                id_kategori = :id_kat,
                harga = :harga,
                stok = :stok
            WHERE id_obat = :id";

    $update = $pdo->prepare($sql);
    $update->execute([
        ':kode' => $_POST['kode_obat'],
        ':nama' => $_POST['nama_obat'],
        ':id_kat' => $_POST['id_kategori'],
        ':harga' => $_POST['harga'],
        ':stok' => $_POST['stok'],
        ':id' => $id
    ]);

    header("Location: index.php");
    exit;
}

$title = "Edit Data Obat";
$active_menu = "obat";

ob_start();
?>

<div class="header-section">
    <h2>Edit Data Obat</h2>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>

<form method="POST">
    <div class="form-group">
        <label>Kode Obat</label>
        <input type="text" name="kode_obat" class="form-control"
               value="<?= htmlspecialchars($obat['kode_obat']) ?>" required>
    </div>

    <div class="form-group">
        <label>Nama Obat</label>
        <input type="text" name="nama_obat" class="form-control"
               value="<?= htmlspecialchars($obat['nama_obat']) ?>" required>
    </div>

    <div class="form-group">
        <label>Kategori Obat</label>
        <select name="id_kategori" class="form-control" required>
            <?php foreach ($kategoriList as $kat): ?>
                <option value="<?= $kat['id_kategori'] ?>"
                    <?= $kat['id_kategori'] == $obat['id_kategori'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($kat['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Harga (Rp)</label>
        <input type="number" name="harga" class="form-control"
               value="<?= $obat['harga'] ?>" required min="0">
    </div>

    <div class="form-group">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control"
               value="<?= $obat['stok'] ?>" required min="0">
    </div>

    <button type="submit" class="btn btn-primary">Update Obat</button>
</form>

<?php
$content = ob_get_clean();
require '../layout/template.php';
?>