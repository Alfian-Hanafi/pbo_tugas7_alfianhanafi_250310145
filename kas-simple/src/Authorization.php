<?php
/** AUTHORIZATION ACCESS: menentukan apa yang boleh dilakukan tiap role. */
class Authorization
{
    private const IZIN = [
        'admin' => ['transaksi.tambah', 'transaksi.hapus', 'kategori.kelola'],
        'user'  => ['transaksi.tambah'],
    ];

    private string $role;

    public function __construct(string $role)
    {
        $this->role = $role;
    }

    public function bisa(string $izin): bool
    {
        return in_array($izin, self::IZIN[$this->role] ?? [], true);
    }

    /** Hentikan halaman jika tidak punya izin. */
    public function wajib(string $izin): void
    {
        if (!$this->bisa($izin)) {
            http_response_code(403);
            exit('<h3>403 - Akses ditolak</h3><a href="index.php">Kembali</a>');
        }
    }
}
