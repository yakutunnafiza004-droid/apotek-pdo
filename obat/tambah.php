<?php
require '../config/koneksi.php';

$kategoriList = $pdo->query("SELECT * FROM kategori_obat ORDER BY nama_kategori ASC")->fetchAll();

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $sql = "INSERT INTO obat (kode_obat, nama_obat, id_kategori, harga, stok)
                VALUES (:kode, :nama, :id_kat, :harga, :stok)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':kode' => $_POST['kode_obat'],
            ':nama' => $_POST['nama_obat'],
            ':id_kat' => $_POST['id_kategori'],
            ':harga' => $_POST['harga'],
            ':stok' => $_POST['stok']
        ]);

        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $error = "Gagal menyimpan data. Kode obat mungkin sudah terdaftar.";
    }
}

$title = "Tambah Obat";
$active_menu = "obat";

ob_start();
?>

<div class="header-section">
    <h2>Tambah Data Obat</h2>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>

<?php if ($error): ?>
    <div class="alert"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST">
    <div class="form-group">
        <label>Kode Obat</label>
        <input type="text" name="kode_obat" class="form-control" required placeholder="Contoh: OBT-004">
    </div>

    <div class="form-group">
        <label>Nama Obat</label>
        <input type="text" name="nama_obat" class="form-control" required placeholder="Contoh: Ibuprofen 400mg">
    </div>

    <div class="form-group">
        <label>Kategori Obat</label>
        <select name="id_kategori" class="form-control" required>
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($kategoriList as $kat): ?>
                <option value="<?= $kat['id_kategori'] ?>">
                    <?= htmlspecialchars($kat['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Harga (Rp)</label>
        <input type="number" name="harga" class="form-control" required min="0">
    </div>

    <div class="form-group">
        <label>Stok Awal</label>
        <input type="number" name="stok" class="form-control" required min="0">
    </div>

    <button type="submit" class="btn btn-primary">Simpan Obat</button>
</form>

<?php
$content = ob_get_clean();
require '../layout/template.php';
?>