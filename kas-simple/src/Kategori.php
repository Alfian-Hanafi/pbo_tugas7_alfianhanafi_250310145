<?php
class Kategori
{
    public const JENIS = ['pemasukan', 'pengeluaran'];

    private ?int $id;
    private string $nama;
    private string $jenis;

    public function __construct(string $nama, string $jenis, ?int $id = null)
    {
        $nama = trim($nama);
        if ($nama === '') {
            throw new InvalidArgumentException('Nama kategori wajib diisi.');
        }
        if (!in_array($jenis, self::JENIS, true)) {
            throw new InvalidArgumentException('Jenis kategori tidak valid.');
        }
        $this->id = $id;
        $this->nama = $nama;
        $this->jenis = $jenis;
    }

    public static function dariBaris(array $baris): self
    {
        return new self($baris['nama'], $baris['jenis'], (int) $baris['id']);
    }

    public function getId(): ?int { return $this->id; }
    public function getNama(): string { return $this->nama; }
    public function getJenis(): string { return $this->jenis; }
}
