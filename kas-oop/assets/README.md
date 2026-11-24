# Kas Sederhana (PHP OOP)

Aplikasi web pencatat kas sederhana untuk tugas OOP.

## Cara menjalankan
Syarat: PHP 8.0+ dengan extension `pdo_sqlite` aktif (di XAMPP biasanya sudah aktif).

    cd kas-oop
    php -S localhost:8000

Buka http://localhost:8000 . Database SQLite dibuat otomatis di folder `data/`.
(Atau letakkan folder ini di `htdocs` XAMPP lalu buka lewat localhost.)

## Pemenuhan kriteria
1. Multiple class: Database, Kategori, Transaksi, Pemasukan, Pengeluaran, KategoriRepository, TransaksiRepository, Laporan
2. Inheritance: Pemasukan dan Pengeluaran extends Transaksi (abstract)
3. Access modifier: public, protected, private (src/Transaksi.php)
4. Public/static method: Database::getKoneksi(), Transaksi::buat(), Transaksi::rupiah(), Laporan::saldo()
5. Relasi tabel: transaksi.kategori_id -> kategori.id (foreign key)
6. Konsep OOP: encapsulation, inheritance, abstraction (abstract class), polymorphism (getPengaruhSaldo)
