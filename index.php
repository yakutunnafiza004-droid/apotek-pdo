<?php
require 'config/koneksi.php';

$jml_kategori = $pdo->query("SELECT COUNT(*) FROM kategori_obat")->fetchColumn();
$jml_obat = $pdo->query("SELECT COUNT(*) FROM obat")->fetchColumn();

// Pengaturan Template
$title = "Dashboard";
$active_menu = "dashboard";

ob_start();
?>

<div class="header-section">
    <h2>Dashboard Apotek</h2>
</div>

<p>Praktikum CRUD PHP PDO dengan sistem <strong>Master Layout Templating</strong>.</p>

<div class="card-grid">
    <div class="card">
        <h3>Total Kategori Obat</h3>
        <p><?= $jml_kategori ?> Kategori</p>
    </div>

    <div class="card">
        <h3>Total Jenis Obat</h3>
        <p><?= $jml_obat ?> Item</p>
    </div>
</div>

<?php
$content = ob_get_clean();
require 'layout/template.php';
?>