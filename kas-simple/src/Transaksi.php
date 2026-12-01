<?php
class Transaksi
{
    private ?int $id;
    private string $jenis;
    private int $kategoriId;
    private float $jumlah;
    private string $tanggal;

    public string $keterangan;
    public string $namaKategori = '';

    private function __construct(?int $id, string $jenis, int $kategoriId, float $jumlah, string $keterangan, string $tanggal)
    {
        $this->id = $id;
        $this->jenis = $jenis;
        $this->kategoriId = $kategoriId;
        $this->jumlah = $jumlah;
        $this->keterangan = $keterangan;
        $this->tanggal = $tanggal;
    }

    /** Membuat transaksi baru dengan validasi. */
    public static function buat(string $jenis, int $kategoriId, float $jumlah, string $keterangan, string $tanggal): self
    {
        if (!in_array($jenis, Kategori::JENIS, true)) {
            throw new InvalidArgumentException('Jenis transaksi tidak valid.');
        }
        if ($jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah harus lebih dari 0.');
        }
        $keterangan = trim($keterangan);
        if ($keterangan === '') {
            throw new InvalidArgumentException('Keterangan wajib diisi.');
        }
        $tgl = DateTime::createFromFormat('Y-m-d', $tanggal);
        if (!$tgl || $tgl->format('Y-m-d') !== $tanggal) {
            throw new InvalidArgumentException('Format tanggal tidak valid.');
        }
        return new self(null, $jenis, $kategoriId, $jumlah, $keterangan, $tanggal);
    }

    /** Membentuk objek dari baris database. */
    public static function dariBaris(array $b): self
    {
        $t = new self((int) $b['id'], $b['jenis'], (int) $b['kategori_id'], (float) $b['jumlah'], $b['keterangan'], $b['tanggal']);
        $t->namaKategori = $b['nama_kategori'] ?? '';
        return $t;
    }

    public static function rupiah(float $angka): string
    {
        return ($angka < 0 ? '-' : '') . 'Rp ' . number_format(abs($angka), 0, ',', '.');
    }

    public function getId(): ?int { return $this->id; }
    public function getJenis(): string { return $this->jenis; }
    public function getKategoriId(): int { return $this->kategoriId; }
    public function getJumlah(): float { return $this->jumlah; }
    public function getTanggal(): string { return $this->tanggal; }

    public function getTanggalTampil(): string
    {
        return date('d/m/Y', strtotime($this->tanggal));
    }

    /** Pemasukan menambah saldo, pengeluaran mengurangi. */
    public function getPengaruhSaldo(): float
    {
        return $this->jenis === 'pemasukan' ? $this->jumlah : -$this->jumlah;
    }
}
