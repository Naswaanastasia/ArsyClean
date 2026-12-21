<?php

namespace App\Services\ArsyClean;

use InvalidArgumentException;

class InventarisService
{
    public function kurangiStok(int $stokSaatIni, int $jumlahDipakai, int $batasMinimum = 5): array
    {
        if ($stokSaatIni < 0) {
            throw new InvalidArgumentException('Stok saat ini tidak boleh negatif.');
        }

        if ($jumlahDipakai <= 0) {
            throw new InvalidArgumentException('Jumlah pemakaian harus lebih dari 0.');
        }

        if ($jumlahDipakai > $stokSaatIni) {
            throw new InvalidArgumentException('Stok bahan tidak mencukupi.');
        }

        $sisaStok = $stokSaatIni - $jumlahDipakai;
        $perluRestock = $sisaStok <= $batasMinimum;

        return [
            'sisa_stok' => $sisaStok,
            'perlu_restock' => $perluRestock,
        ];
    }
}
