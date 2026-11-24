<?php
// Akses database untuk tabel transaksi (relasi ke kategori).
class TransaksiRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getKoneksi();
    }

    public function semua(): array
    {
        $sql = 'SELECT t.*, k.nama AS nama_kategori
                FROM transaksi t
                JOIN kategori k ON k.id = t.kategori_id
                ORDER BY t.tanggal DESC, t.id DESC';
        $hasil = [];
        foreach ($this->db->query($sql)->fetchAll() as $b) {
            $trx = Transaksi::buat(
                $b['jenis'],
                (int) $b['kategori_id'],
                (float) $b['jumlah'],
                $b['keterangan'],
                $b['tanggal'],
                (int) $b['id']
            );
            $trx->namaKategori = $b['nama_kategori'];
            $hasil[] = $trx;
        }
        return $hasil;
    }

    public function simpan(Transaksi $trx): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO transaksi (kategori_id, tanggal, keterangan, jumlah, jenis)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $trx->getKategoriId(),
            $trx->tanggal,
            $trx->keterangan,
            $trx->getJumlah(),
            $trx->getJenis(),
        ]);
    }

    public function hapus(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM transaksi WHERE id = ?');
        $stmt->execute([$id]);
    }
}
