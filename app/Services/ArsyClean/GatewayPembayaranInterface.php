<?php

namespace App\Services\ArsyClean;

interface GatewayPembayaranInterface
{
    public function bayar(string $kodePesanan, int $nominal, string $metode): array;
}
