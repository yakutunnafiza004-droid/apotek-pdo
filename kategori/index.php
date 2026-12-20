<?php
require '../config/koneksi.php';

$stmt = $pdo->query("
    SELECT * FROM kategori_obat
    ORDER BY id_kategori DESC
");
$kategoriList = $stmt->fetchAll();

$title = "Data Kategori Obat";
$active_menu = "kategori";

ob_start();
?>

<div class="header-section">
    <h2>Data Kategori Obat</h2>
    <a href="tambah.php" class="btn btn-primary">+ Tambah Kategori</a>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php if (empty($kategoriList)): ?>
            <tr>
                <td colspan="3">Belum ada data kategori.</td>
            </tr>
        <?php else: ?>
            <?php $no = 1; ?>
            <?php foreach ($kategoriList as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id_kategori'] ?>"
                           class="btn btn-warning">Edit</a>

                        <a href="hapus.php?id=<?= $row['id_kategori'] ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
require '../layout/template.php';
?>