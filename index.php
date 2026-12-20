<?php
require '../config/koneksi.php';

$stmt = $pdo->query("
    SELECT obat.*, kategori_obat.nama_kategori
    FROM obat
    JOIN kategori_obat
    ON obat.id_kategori = kategori_obat.id_kategori
    ORDER BY obat.id_obat DESC
");

$obatList = $stmt->fetchAll();

$title = "Data Obat";
$active_menu = "obat";

ob_start();
?>

<div class="header-section">
    <h2>Data Obat</h2>
    <a href="tambah.php" class="btn btn-primary">+ Tambah Obat</a>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Obat</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php if (empty($obatList)): ?>
            <tr>
                <td colspan="6">Belum ada data obat.</td>
            </tr>
        <?php else: ?>
            <?php $no = 1; ?>
            <?php foreach ($obatList as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_obat']) ?></td>
                    <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td><?= htmlspecialchars($row['stok']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id_obat'] ?>"
                           class="btn btn-warning">Edit</a>

                        <a href="hapus.php?id=<?= $row['id_obat'] ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Yakin ingin menghapus obat ini?')">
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