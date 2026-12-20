<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistem Apotek' ?> - Apotek Sehat</title>
    <link rel="stylesheet" href="<?= $base_url ?>/assets/style.css">
</head>
<body>

    <nav class="navbar">
        <h1>Apotek Sehat</h1>

        <ul>
            <li>
                <a href="<?= $base_url ?>/index.php"
                   class="<?= ($active_menu ?? '') == 'dashboard' ? 'active' : '' ?>">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="<?= $base_url ?>/kategori/index.php"
                   class="<?= ($active_menu ?? '') == 'kategori' ? 'active' : '' ?>">
                    Kategori Obat
                </a>
            </li>

            <li>
                <a href="<?= $base_url ?>/obat/index.php"
                   class="<?= ($active_menu ?? '') == 'obat' ? 'active' : '' ?>">
                    Data Obat
                </a>
            </li>
        </ul>
    </nav>

    <div class="container">
        <?= $content ?>
    </div>

</body>
</html>