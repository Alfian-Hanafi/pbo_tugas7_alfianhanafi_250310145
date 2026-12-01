# Kas Sederhana (versi sederhana) - UTS PBO

Jalankan: taruh folder di htdocs (XAMPP) lalu buka `login.php`. Database SQLite dibuat otomatis di `data/`.

Akun: `admin / admin123` (admin), `user / user123` (user biasa).

- `src/Auth.php`          : authentication (login, logout, cek login)
- `src/Authorization.php` : authorization (izin per role)
- `assets/style.css`      : CSS native

| Izin             | admin | user |
|------------------|:-----:|:----:|
| lihat data       |  ya   |  ya  |
| tambah transaksi |  ya   |  ya  |
| hapus transaksi  |  ya   |      |
| kelola kategori  |  ya   |      |
