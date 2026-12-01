<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($judul) ?> - Kas Sederhana</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <div class="menu">
        <strong>Kas Sederhana</strong>
        <a href="index.php">Transaksi</a>
        <a href="kategori.php">Kategori</a>
    </div>
    <div class="menu">
        <span><?= htmlspecialchars($auth->getNama()) ?> (<?= htmlspecialchars($auth->getRole()) ?>)</span>
        <a href="logout.php">Keluar</a>
    </div>
</header>
<main>
    <?php if ($pesan !== ''): ?>
        <div class="pesan <?= $error ? 'error' : '' ?>"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>
