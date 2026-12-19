<?php

namespace App;

class Rekening
{
    public function __construct(private float $saldo = 0)
    {
    }

    public function setor(float $jumlah): void
    {
        $this->saldo += $jumlah;
    }

    public function tarik(float $jumlah): void
    {
        if ($jumlah > $this->saldo) {
            throw new SaldoTidakCukupException($this->saldo, $jumlah);
        }
        $this->saldo -= $jumlah;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}