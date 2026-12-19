<?php

namespace App;

use Exception;

class NilaiTidakValidException extends Exception
{
    public function __construct(int $nilai)
    {
        parent::__construct("Nilai {$nilai} tidak valid. Harus antara 0 sampai 100.");
    }
}