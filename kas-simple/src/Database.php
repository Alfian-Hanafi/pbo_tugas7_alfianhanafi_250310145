<?php
/** Koneksi SQLite (otomatis membuat file, tabel, dan data awal). */
class Database
{
    private static ?PDO $pdo = null;

    public static function koneksi(): PDO
    {
        if (self::$pdo === null) {
            $pdo = new PDO('sqlite:' . __DIR__ . '/../data/kas.sqlite');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $pdo->exec('PRAGMA foreign_keys = ON');

            $pdo->exec("CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                username TEXT NOT NULL UNIQUE,
                nama TEXT NOT NULL,
                password_hash TEXT NOT NULL,
                role TEXT NOT NULL
            )");
            $pdo->exec("CREATE TABLE IF NOT EXISTS kategori (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nama TEXT NOT NULL,
                jenis TEXT NOT NULL,
                UNIQUE (nama, jenis)
            )");
            $pdo->exec("CREATE TABLE IF NOT EXISTS transaksi (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                kategori_id INTEGER NOT NULL REFERENCES kategori(id),
                jenis TEXT NOT NULL,
                jumlah REAL NOT NULL,
                keterangan TEXT NOT NULL,
                tanggal TEXT NOT NULL
            )");

            if ((int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0) {
                $stmt = $pdo->prepare('INSERT INTO users (username, nama, password_hash, role) VALUES (?, ?, ?, ?)');
                $stmt->execute(['admin', 'Administrator', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
                $stmt->execute(['user', 'Pengguna Biasa', password_hash('user123', PASSWORD_DEFAULT), 'user']);
            }
            if ((int) $pdo->query('SELECT COUNT(*) FROM kategori')->fetchColumn() === 0) {
                $stmt = $pdo->prepare('INSERT INTO kategori (nama, jenis) VALUES (?, ?)');
                foreach ([['Uang Saku', 'pemasukan'], ['Gaji', 'pemasukan'], ['Makan', 'pengeluaran'], ['Transportasi', 'pengeluaran']] as $k) {
                    $stmt->execute($k);
                }
            }
            self::$pdo = $pdo;
        }
        return self::$pdo;
    }
}
