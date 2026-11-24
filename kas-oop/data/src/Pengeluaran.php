<?php
// Inheritance: Pengeluaran mewarisi Transaksi.
class Pengeluaran extends Transaksi
{
    public function getJenis(): string
    {
        return 'pengeluaran';
    }

    protected function hitungPengaruhSaldo(): float
    {
        return -$this->jumlah; // mengurangi saldo
    }
}
