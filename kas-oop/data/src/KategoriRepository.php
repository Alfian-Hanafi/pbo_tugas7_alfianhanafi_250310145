<?php
// Akses database untuk tabel kategori.
class KategoriRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getKoneksi();
    }

    public function semua(): array
    {
        $hasil = [];
        $baris = $this->db->query('SELECT * FROM kategori ORDER BY jenis, nama')->fetchAll();
        foreach ($baris as $b) {
            $hasil[] = new Kategori($b['nama'], $b['jenis'], (int) $b['id']);
        }
        return $hasil;
    }

    public function cari(int $id): ?Kategori
    {
        $stmt = $this->db->prepare('SELECT * FROM kategori WHERE id = ?');
        $stmt->execute([$id]);
        $b = $stmt->fetch();
        return $b ? new Kategori($b['nama'], $b['jenis'], (int) $b['id']) : null;
    }

    public function simpan(Kategori $kategori): void
    {
        $stmt = $this->db->prepare('INSERT INTO kategori (nama, jenis) VALUES (?, ?)');
        $stmt->execute([$kategori->getNama(), $kategori->getJenis()]);
    }

    // Gagal (false) jika kategori masih dipakai transaksi (foreign key)
    public function hapus(int $id): bool
    {
        try {
            $stmt = $this->db->prepare('DELETE FROM kategori WHERE id = ?');
            $stmt->execute([$id]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
}
