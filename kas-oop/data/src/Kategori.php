<?php
// Class untuk data kategori (induk dari tabel transaksi).
class Kategori
{
    private ?int $id;
    private string $nama;
    private string $jenis;

    public function __construct(string $nama, string $jenis, ?int $id = null)
    {
        if (trim($nama) === '') {
            throw new InvalidArgumentException('Nama kategori tidak boleh kosong.');
        }
        if (!in_array($jenis, ['pemasukan', 'pengeluaran'], true)) {
            throw new InvalidArgumentException('Jenis kategori tidak valid.');
        }
        $this->nama  = trim($nama);
        $this->jenis = $jenis;
        $this->id    = $id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getJenis(): string
    {
        return $this->jenis;
    }
}
