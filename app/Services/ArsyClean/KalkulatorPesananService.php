<?php

namespace App\Services\ArsyClean;

use InvalidArgumentException;

class KalkulatorPesananService
{
    public function hitungTotal(float $beratKg, int $tarifPerKg, bool $antarJemput = false, int $ongkir = 10000): int
    {
        if ($beratKg <= 0) {
            throw new InvalidArgumentException('Berat cucian harus lebih dari 0 Kg.');
        }

        if ($tarifPerKg <= 0) {
            throw new InvalidArgumentException('Tarif per Kg tidak valid.');
        }

        $beratEfektif = max(1.0, $beratKg);
        $subtotal = (int) round($beratEfektif * $tarifPerKg);

        return $antarJemput ? $subtotal + $ongkir : $subtotal;
    }
}
