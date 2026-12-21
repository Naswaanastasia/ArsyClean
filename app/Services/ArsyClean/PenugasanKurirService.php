<?php

namespace App\Services\ArsyClean;

use InvalidArgumentException;

class PenugasanKurirService
{
    /**
     * @param array<int, array{nama: string, aktif: bool, beban: int}> $daftarKurir
     * @return array{nama: string, aktif: bool, beban: int}
     */
    public function pilihKurir(array $daftarKurir, int $kapasitasMaks = 10): array
    {
        if ($daftarKurir === []) {
            throw new InvalidArgumentException('Daftar kurir kosong.');
        }

        $kandidat = null;

        foreach ($daftarKurir as $kurir) {
            if (!($kurir['aktif'] ?? false)) {
                continue;
            }

            if (($kurir['beban'] ?? 0) >= $kapasitasMaks) {
                continue;
            }

            if ($kandidat === null || $kurir['beban'] < $kandidat['beban']) {
                $kandidat = $kurir;
            }
        }

        if ($kandidat === null) {
            throw new InvalidArgumentException('Tidak ada kurir aktif yang tersedia.');
        }

        return $kandidat;
    }
}
