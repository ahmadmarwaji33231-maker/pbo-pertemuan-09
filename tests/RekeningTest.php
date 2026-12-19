<?php

use PHPUnit\Framework\TestCase;
use App\Rekening;
use App\SaldoTidakCukupException;

class RekeningTest extends TestCase
{
    public function testTarikMengurangiSaldo(): void
    {
        $r = new Rekening(100000);
        $r->tarik(40000);
        $this->assertEquals(60000, $r->getSaldo());
    }

    public function testSetorMenambahSaldo(): void
    {
        $r = new Rekening(50000);
        $r->setor(25000);
        $this->assertEquals(75000, $r->getSaldo());
    }

    public function testTarikMelebihiSaldoGagal(): void
    {
        $this->expectException(SaldoTidakCukupException::class);
        $r = new Rekening(10000);
        $r->tarik(50000);
    }
}
