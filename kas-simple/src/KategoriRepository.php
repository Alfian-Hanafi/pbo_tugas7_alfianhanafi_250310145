<?php
class KategoriRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::koneksi();
    }

    /** @return Kategori[] */
    public function semua(): array
    {
        $baris = $this->db->query('SELECT * FROM kategori ORDER BY jenis, nama')->fetchAll();
        return array_map([Kategori::class, 'dariBaris'], $baris);
    }

    public function cari(int $id): ?Kategori
    {
        $stmt = $this->db->prepare('SELECT * FROM kategori WHERE id = ?');
        $stmt->execute([$id]);
        $baris = $stmt->fetch();
        return $baris ? Kategori::dariBaris($baris) : null;
    }

    public function simpan(Kategori $kategori): void
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM kategori WHERE nama = ? AND jenis = ?');
        $stmt->execute([$kategori->getNama(), $kategori->getJenis()]);
        if ((int) $stmt->fetchColumn() > 0) {
            throw new InvalidArgumentException('Kategori tersebut sudah ada.');
        }

        $stmt = $this->db->prepare('INSERT INTO kategori (nama, jenis) VALUES (?, ?)');
        $stmt->execute([$kategori->getNama(), $kategori->getJenis()]);
    }

    /** Mengembalikan false jika kategori masih dipakai transaksi. */
    public function hapus(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM transaksi WHERE kategori_id = ?');
        $stmt->execute([$id]);
        if ((int) $stmt->fetchColumn() > 0) {
            return false;
        }

        $stmt = $this->db->prepare('DELETE FROM kategori WHERE id = ?');
        $stmt->execute([$id]);
        return true;
    }
}
