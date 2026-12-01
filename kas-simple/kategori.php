<?php
require_once __DIR__ . '/config.php';

$auth = new Auth();
$auth->wajibLogin();
$otorisasi = new Authorization($auth->getRole());

$repoKat = new KategoriRepository();
$pesan = '';
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $otorisasi->wajib('kategori.kelola');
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
$bolehKelola = $otorisasi->bisa('kategori.kelola');

$judul = 'Kategori';
require __DIR__ . '/header.php';
?>
    <?php if ($bolehKelola): ?>
    <div class="kartu">
        <h3>Tambah Kategori</h3>
        <form method="post" class="form-baris">
            <input type="text" name="nama" placeholder="Nama kategori" required>
            <select name="jenis" required>
                <option value="pemasukan">Pemasukan</option>
                <option value="pengeluaran">Pengeluaran</option>
            </select>
            <button type="submit">Simpan</button>
        </form>
    </div>
    <?php endif; ?>

    <div class="kartu">
        <h3>Daftar Kategori</h3>
        <div class="tabel-wrap">
            <table>
                <tr><th>Nama</th><th>Jenis</th><?php if ($bolehKelola): ?><th></th><?php endif; ?></tr>
                <?php foreach ($kategoriList as $k): ?>
                    <tr>
                        <td><?= htmlspecialchars($k->getNama()) ?></td>
                        <td><?= $k->getJenis() ?></td>
                        <?php if ($bolehKelola): ?>
                        <td>
                            <form method="post" onsubmit="return confirm('Hapus kategori ini?')">
                                <input type="hidden" name="hapus_id" value="<?= $k->getId() ?>">
                                <button class="kecil" type="submit">Hapus</button>
                            </form>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
<?php require __DIR__ . '/footer.php'; ?>
