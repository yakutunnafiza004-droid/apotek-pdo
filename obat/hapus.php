<?php
require '../config/koneksi.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM obat WHERE id_obat = :id");
$stmt->execute([':id' => $id]);

header("Location: index.php");
exit;
?>