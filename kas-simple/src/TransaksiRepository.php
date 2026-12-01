<?php
class TransaksiRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::koneksi();
    }

    /** @return Transaksi[] */
    public function semua(): array
    {
        $sql = 'SELECT t.*, k.nama AS nama_kategori
                FROM transaksi t
                JOIN kategori k ON k.id = t.kategori_id
                ORDER BY t.tanggal DESC, t.id DESC';
        return array_map([Transaksi::class, 'dariBaris'], $this->db->query($sql)->fetchAll());
    }

    public function simpan(Transaksi $t): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO transaksi (kategori_id, jenis, jumlah, keterangan, tanggal) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$t->getKategoriId(), $t->getJenis(), $t->getJumlah(), $t->keterangan, $t->getTanggal()]);
    }

    public function hapus(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM transaksi WHERE id = ?');
        $stmt->execute([$id]);
    }
}
