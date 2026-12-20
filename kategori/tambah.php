<?php
require '../config/koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kategori = trim($_POST['nama_kategori']);

    if ($nama_kategori == '') {
        $error = "Nama kategori tidak boleh kosong!";
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO kategori_obat (nama_kategori)
                 VALUES (:nama_kategori)"
            );

            $stmt->execute([
                ':nama_kategori' => $nama_kategori
            ]);

            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $error = "Gagal menyimpan kategori.";
        }
    }
}

$title = "Tambah Kategori";
$active_menu = "kategori";

ob_start();
?>

<div class="header-section">
    <h2>Tambah Kategori Obat</h2>
</div>

<?php if ($error): ?>
    <div class="alert"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST">
    <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text"
               name="nama_kategori"
               class="form-control"
               required>
    </div>

    <button type="submit" class="btn btn-primary">
        Simpan
    </button>

    <a href="index.php" class="btn btn-secondary">
        Kembali
    </a>
</form>

<?php
$content = ob_get_clean();
require '../layout/template.php';
?>