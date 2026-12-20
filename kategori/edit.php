<?php
require '../config/koneksi.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare(
    "SELECT * FROM kategori_obat WHERE id_kategori = :id"
);
$stmt->execute([':id' => $id]);
$kategori = $stmt->fetch();

if (!$kategori) {
    header("Location: index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kategori = trim($_POST['nama_kategori']);

    if ($nama_kategori == '') {
        $error = "Nama kategori tidak boleh kosong!";
    } else {
        $stmt = $pdo->prepare(
            "UPDATE kategori_obat
             SET nama_kategori = :nama_kategori
             WHERE id_kategori = :id"
        );

        $stmt->execute([
            ':nama_kategori' => $nama_kategori,
            ':id' => $id
        ]);

        header("Location: index.php");
        exit;
    }
}

$title = "Edit Kategori";
$active_menu = "kategori";

ob_start();
?>

<div class="header-section">
    <h2>Edit Kategori Obat</h2>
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
               value="<?= htmlspecialchars($kategori['nama_kategori']) ?>"
               required>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

<?php
$content = ob_get_clean();
require '../layout/template.php';
?>