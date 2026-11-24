<?php
// Inheritance: Pemasukan mewarisi Transaksi.
class Pemasukan extends Transaksi
{
    public function getJenis(): string
    {
        return 'pemasukan';
    }

    protected function hitungPengaruhSaldo(): float
    {
        return $this->jumlah; // menambah saldo
    }
}
