<?php
date_default_timezone_set('Asia/Jakarta');

// Autoload sederhana: class dimuat otomatis dari folder src/
spl_autoload_register(function (string $namaClass): void {
    $file = __DIR__ . '/src/' . $namaClass . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

// Session dipakai untuk menyimpan status login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
