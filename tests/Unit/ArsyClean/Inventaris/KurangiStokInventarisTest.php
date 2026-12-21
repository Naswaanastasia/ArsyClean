<?php

namespace Tests\Unit\ArsyClean\Inventaris;

use App\Services\ArsyClean\InventarisService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class KurangiStokInventarisTest extends TestCase
{
    private InventarisService $service;

    protected function setUp(): void
    {
        $this->service = new InventarisService();
    }

    public function testKurangiStokNormalTanpaRestock(): void
    {
        $hasil = $this->service->kurangiStok(20, 5, 5);

        $this->assertSame(15, $hasil['sisa_stok']);
        $this->assertFalse($hasil['perlu_restock']);
    }

    public function testKurangiStokMemicuRestock(): void
    {
        $hasil = $this->service->kurangiStok(10, 5, 5);

        $this->assertSame(5, $hasil['sisa_stok']);
        $this->assertTrue($hasil['perlu_restock']);
    }

    public function testKurangiStokMelebihiStok(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->kurangiStok(3, 5);
    }

    public function testKurangiStokNegatifAtauJumlahNol(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->kurangiStok(-1, 1);
    }
}
