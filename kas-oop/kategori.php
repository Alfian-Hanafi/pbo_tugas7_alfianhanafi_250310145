<?php
require_once __DIR__ . '/config.php';

$repoKat = new KategoriRepository();
$pesan = '';
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['hapus_id'])) {
            if ($repoKat->hapus((int) $_POST['hapus_id'])) {
                $pesan = 'Kategori dihapus.';
            } else {
                $pesan = 'Kategori tidak bisa dihapus karena masih dipakai transaksi.';
                $error = true;
            }
        } else {
            $repoKat->simpan(new Kategori($_POST['nama'] ?? '', $_POST['jenis'] ?? ''));
            $pesan = 'Kategori berhasil ditambahkan.';
        }
    } catch (InvalidArgumentException $e) {
        $pesan = $e->getMessage();
        $error = true;
    }
}

$kategoriList = $repoKat->semua();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kategori - Kas Sederhana</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <a href="index.php">Transaksi</a>
    <a href="kategori.php">Kategori</a>
</header>
<main>
    <?php if ($pesan !== ''): ?>
        <div class="pesan <?= $error ? 'error' : '' ?>"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <div class="kartu">
        <h3>Tambah Kategori</h3>
        <form method="post">
            <input type="text" name="nama" placeholder="Nama kategori" required>
            <select name="jenis" required>
                <option value="pemasukan">Pemasukan</option>
                <option value="pengeluaran">Pengeluaran</option>
            </select>
            <button type="submit">Simpan</button>
        </form>
    </div>

    <div class="kartu">
        <h3>Daftar Kategori</h3>
        <table>
            <tr><th>Nama</th><th>Jenis</th><th></th></tr>
            <?php foreach ($kategoriList as $k): ?>
                <tr>
                    <td><?= htmlspecialchars($k->getNama()) ?></td>
                    <td><?= $k->getJenis() ?></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Hapus kategori ini?')">
                            <input type="hidden" name="hapus_id" value="<?= $k->getId() ?>">
                            <button class="kecil" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</main>
</body>
</html>
