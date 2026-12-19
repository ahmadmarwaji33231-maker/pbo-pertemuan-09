<?php

use PHPUnit\Framework\TestCase;
use App\Siswa;
use App\NilaiTidakValidException;

class SiswaTest extends TestCase
{
    public function testSetNilaiValid(): void
    {
        $s = new Siswa();
        $s->setNilai(85);
        $this->assertEquals(85, $s->getNilai());
    }

    public function testSetNilaiMelebihiBatasGagal(): void
    {
        $this->expectException(NilaiTidakValidException::class);
        $s = new Siswa();
        $s->setNilai(150);
    }
}