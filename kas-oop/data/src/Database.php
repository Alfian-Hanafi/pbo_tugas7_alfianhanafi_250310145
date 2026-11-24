<?php
// Mengelola koneksi SQLite dan membuat tabel saat pertama dijalankan.
class Database
{
    private static ?PDO $koneksi = null;

    // static + public: dipanggil tanpa membuat object
    public static function getKoneksi(): PDO
    {
        if (self::$koneksi === null) {
            $folder = __DIR__ . '/../data';
            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }
            self::$koneksi = new PDO('sqlite:' . $folder . '/kas.sqlite');
            self::$koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$koneksi->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            self::$koneksi->exec('PRAGMA foreign_keys = ON');
            self::buatTabel();
        }
        return self::$koneksi;
    }

    private static function buatTabel(): void
    {
        self::$koneksi->exec('
            CREATE TABLE IF NOT EXISTS kategori (
                id    INTEGER PRIMARY KEY AUTOINCREMENT,
                nama  TEXT NOT NULL,
                jenis TEXT NOT NULL CHECK (jenis IN (\'pemasukan\', \'pengeluaran\'))
            )
        ');
        self::$koneksi->exec('
            CREATE TABLE IF NOT EXISTS transaksi (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                kategori_id INTEGER NOT NULL,
                tanggal     TEXT NOT NULL,
                keterangan  TEXT NOT NULL,
                jumlah      REAL NOT NULL,
                jenis       TEXT NOT NULL,
                FOREIGN KEY (kategori_id) REFERENCES kategori(id)
            )
        ');

        // Isi data awal kategori jika masih kosong
        $total = (int) self::$koneksi->query('SELECT COUNT(*) FROM kategori')->fetchColumn();
        if ($total === 0) {
            self::$koneksi->exec('
                INSERT INTO kategori (nama, jenis) VALUES
                (\'Uang Saku\', \'pemasukan\'),
                (\'Beasiswa\', \'pemasukan\'),
                (\'Makan\', \'pengeluaran\'),
                (\'Transportasi\', \'pengeluaran\')
            ');
        }
    }
}
