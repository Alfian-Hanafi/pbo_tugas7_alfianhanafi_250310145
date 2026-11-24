<?php
// Menghitung ringkasan dari kumpulan transaksi (polymorphism).
class Laporan
{
    public static function saldo(array $daftar): float
    {
        $total = 0;
        foreach ($daftar as $trx) {
            $total += $trx->getPengaruhSaldo();
        }
        return $total;
    }

    public static function totalPerJenis(array $daftar, string $jenis): float
    {
        $total = 0;
        foreach ($daftar as $trx) {
            if ($trx->getJenis() === $jenis) {
                $total += $trx->getJumlah();
            }
        }
        return $total;
    }
}
