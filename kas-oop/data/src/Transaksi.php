<?php
// Class induk (abstract) untuk semua transaksi kas.
abstract class Transaksi
{
    private ?int $id;                    // private: hanya class ini
    protected int $kategoriId;           // protected: class ini + turunan
    protected float $jumlah;
    public string $keterangan;           // public: bebas diakses
    public string $tanggal;
    public ?string $namaKategori = null; // diisi saat data diambil dari database

    public function __construct(
        int $kategoriId,
        float $jumlah,
        string $keterangan,
        string $tanggal,
        ?int $id = null
    ) {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException('Jumlah harus lebih dari 0.');
        }
        if (trim($keterangan) === '') {
            throw new InvalidArgumentException('Keterangan tidak boleh kosong.');
        }
        $this->kategoriId = $kategoriId;
        $this->jumlah     = $jumlah;
        $this->keterangan = trim($keterangan);
        $this->tanggal    = $tanggal;
        $this->id         = $id;
    }

    // Method abstract: wajib dibuat oleh class turunan
    abstract public function getJenis(): string;
    abstract protected function hitungPengaruhSaldo(): float;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getKategoriId(): int
    {
        return $this->kategoriId;
    }

    public function getJumlah(): float
    {
        return $this->jumlah;
    }

    // public: membungkus method protected agar bisa dipakai dari luar
    public function getPengaruhSaldo(): float
    {
        return $this->hitungPengaruhSaldo();
    }

    public function getTanggalTampil(): string
    {
        return $this->ubahFormatTanggal($this->tanggal);
    }

    // private: helper internal
    private function ubahFormatTanggal(string $tanggal): string
    {
        $waktu = strtotime($tanggal);
        return $waktu ? date('d-m-Y', $waktu) : $tanggal;
    }

    // static + public: factory, memilih class turunan sesuai jenis
    public static function buat(
        string $jenis,
        int $kategoriId,
        float $jumlah,
        string $keterangan,
        string $tanggal,
        ?int $id = null
    ): Transaksi {
        return match ($jenis) {
            'pemasukan'   => new Pemasukan($kategoriId, $jumlah, $keterangan, $tanggal, $id),
            'pengeluaran' => new Pengeluaran($kategoriId, $jumlah, $keterangan, $tanggal, $id),
            default       => throw new InvalidArgumentException('Jenis transaksi tidak dikenal.'),
        };
    }

    // static + public: format angka ke Rupiah
    public static function rupiah(float $angka): string
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }
}
