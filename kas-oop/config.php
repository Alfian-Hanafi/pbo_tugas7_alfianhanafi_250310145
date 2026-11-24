<?php
// Autoload sederhana: class dimuat otomatis dari folder src/
spl_autoload_register(function (string $namaClass): void {
    $file = __DIR__ . '/src/' . $namaClass . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});
