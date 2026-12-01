<?php
class Laporan
{
    /** @param Transaksi[] $daftar */
    public static function totalPerJenis(array $daftar, string $jenis): float
    {
        $total = 0.0;
        foreach ($daftar as $t) {
            if ($t->getJenis() === $jenis) {
                $total += $t->getJumlah();
            }
        }
        return $total;
    }

    /** @param Transaksi[] $daftar */
    public static function saldo(array $daftar): float
    {
        return self::totalPerJenis($daftar, 'pemasukan') - self::totalPerJenis($daftar, 'pengeluaran');
    }
}
