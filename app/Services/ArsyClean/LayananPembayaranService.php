<?php

namespace App\Services\ArsyClean;

use InvalidArgumentException;

class LayananPembayaranService
{
    public function __construct(
        private GatewayPembayaranInterface $gateway
    ) {}

    public function proses(string $kodePesanan, int $nominal, string $metode): array
    {
        if (trim($kodePesanan) === '') {
            throw new InvalidArgumentException('Kode pesanan wajib diisi.');
        }

        if ($nominal <= 0) {
            throw new InvalidArgumentException('Nominal pembayaran harus lebih dari 0.');
        }

        $metodeValid = ['qris', 'transfer', 'tunai'];
        if (!in_array($metode, $metodeValid, true)) {
            throw new InvalidArgumentException('Metode pembayaran tidak valid.');
        }

        $hasil = $this->gateway->bayar($kodePesanan, $nominal, $metode);

        return [
            'kode_pesanan' => $kodePesanan,
            'nominal' => $nominal,
            'metode' => $metode,
            'status' => $hasil['status'] ?? 'gagal',
            'referensi' => $hasil['referensi'] ?? null,
        ];
    }
}
