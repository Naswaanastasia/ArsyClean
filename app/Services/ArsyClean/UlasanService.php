<?php

namespace App\Services\ArsyClean;

use InvalidArgumentException;

class UlasanService
{
    /**
     * @param array<int, int> $daftarRating
     * @return array{rata_rata: float, jumlah: int, kategori: string}
     */
    public function ringkas(array $daftarRating): array
    {
        if ($daftarRating === []) {
            return [
                'rata_rata' => 0.0,
                'jumlah' => 0,
                'kategori' => 'belum_ada_ulasan',
            ];
        }

        foreach ($daftarRating as $rating) {
            if (!is_int($rating) || $rating < 1 || $rating > 5) {
                throw new InvalidArgumentException('Rating harus berupa bilangan bulat 1 sampai 5.');
            }
        }

        $jumlah = count($daftarRating);
        $rataRata = round(array_sum($daftarRating) / $jumlah, 1);

        if ($rataRata >= 4.5) {
            $kategori = 'sangat_memuaskan';
        } elseif ($rataRata >= 3.5) {
            $kategori = 'baik';
        } else {
            $kategori = 'perlu_evaluasi';
        }

        return [
            'rata_rata' => $rataRata,
            'jumlah' => $jumlah,
            'kategori' => $kategori,
        ];
    }
}
