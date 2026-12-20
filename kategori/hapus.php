<?php
require '../config/koneksi.php';

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $stmt = $pdo->prepare(
            "DELETE FROM kategori_obat
             WHERE id_kategori = :id"
        );

        $stmt->execute([
            ':id' => $id
        ]);
    } catch (PDOException $e) {
        die("Kategori tidak dapat dihapus karena masih digunakan oleh data obat.");
    }
}

header("Location: index.php");
exit;
?>