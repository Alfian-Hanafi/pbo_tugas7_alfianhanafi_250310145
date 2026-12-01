<?php
require_once __DIR__ . '/config.php';

$auth = new Auth();
$auth->wajibLogin();
$otorisasi = new Authorization($auth->getRole());

$repoTrx = new TransaksiRepository();
$repoKat = new KategoriRepository();
$pesan = '';
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['hapus_id'])) {
            $otorisasi->wajib('transaksi.hapus');
            $repoTrx->hapus((int) $_POST['hapus_id']);
            $pesan = 'Transaksi dihapus.';
        } else {
            $otorisasi->wajib('transaksi.tambah');
            $kategori = $repoKat->cari((int) ($_POST['kategori_id'] ?? 0));
            if ($kategori === null) {
                throw new InvalidArgumentException('Kategori tidak ditemukan.');
            }
            // Jenis transaksi mengikuti jenis kategori yang dipilih
            $trx = Transaksi::buat(
                $kategori->getJenis(),
                $kategori->getId(),
                (float) ($_POST['jumlah'] ?? 0),
                $_POST['keterangan'] ?? '',
                $_POST['tanggal'] ?? date('Y-m-d')
            );
            $repoTrx->simpan($trx);
            $pesan = 'Transaksi berhasil disimpan.';
        }
    } catch (InvalidArgumentException $e) {
        $pesan = $e->getMessage();
        $error = true;
    }
}

$daftar = $repoTrx->semua();
$kategoriList = $repoKat->semua();
$bolehHapus = $otorisasi->bisa('transaksi.hapus');

$judul = 'Transaksi';
require __DIR__ . '/header.php';
?>
    <div class="ringkasan">
        <div>Pemasukan<br><strong class="hijau"><?= Transaksi::rupiah(Laporan::totalPerJenis($daftar, 'pemasukan')) ?></strong></div>
        <div>Pengeluaran<br><strong class="merah"><?= Transaksi::rupiah(Laporan::totalPerJenis($daftar, 'pengeluaran')) ?></strong></div>
        <div>Saldo<br><strong><?= Transaksi::rupiah(Laporan::saldo($daftar)) ?></strong></div>
    </div>

    <div class="kartu">
        <h3>Tambah Transaksi</h3>
        <form method="post" class="form-baris">
            <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>
            <select name="kategori_id" required>
                <?php foreach ($kategoriList as $k): ?>
                    <option value="<?= $k->getId() ?>">
                        <?= htmlspecialchars($k->getNama()) ?> (<?= $k->getJenis() ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="keterangan" placeholder="Keterangan" required>
            <input type="number" name="jumlah" placeholder="Jumlah (Rp)" min="1" step="1" required>
            <button type="submit">Simpan</button>
        </form>
    </div>

    <div class="kartu">
        <h3>Daftar Transaksi</h3>
        <div class="tabel-wrap">
            <table>
                <tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Jumlah</th><?php if ($bolehHapus): ?><th></th><?php endif; ?></tr>
                <?php foreach ($daftar as $t): ?>
                    <tr>
                        <td><?= $t->getTanggalTampil() ?></td>
                        <td><?= htmlspecialchars($t->namaKategori) ?></td>
                        <td><?= htmlspecialchars($t->keterangan) ?></td>
                        <td class="<?= $t->getJenis() === 'pemasukan' ? 'hijau' : 'merah' ?>">
                            <?= Transaksi::rupiah($t->getPengaruhSaldo()) ?>
                        </td>
                        <?php if ($bolehHapus): ?>
                        <td>
                            <form method="post" onsubmit="return confirm('Hapus transaksi ini?')">
                                <input type="hidden" name="hapus_id" value="<?= $t->getId() ?>">
                                <button class="kecil" type="submit">Hapus</button>
                            </form>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                <?php if (count($daftar) === 0): ?>
                    <tr><td colspan="5">Belum ada transaksi.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>
<?php require __DIR__ . '/footer.php'; ?>
