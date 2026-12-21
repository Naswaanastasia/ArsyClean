<?php

namespace Tests\Unit\ArsyClean\Kurir;

use App\Services\ArsyClean\PenugasanKurirService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class PilihKurirTest extends TestCase
{
    private PenugasanKurirService $service;

    protected function setUp(): void
    {
        $this->service = new PenugasanKurirService();
    }

    public function testPilihKurirBebanTerendah(): void
    {
        $kurir = $this->service->pilihKurir([
            ['nama' => 'Budi', 'aktif' => true, 'beban' => 6],
            ['nama' => 'Sari', 'aktif' => true, 'beban' => 2],
            ['nama' => 'Rudi', 'aktif' => false, 'beban' => 0],
        ], 10);

        $this->assertSame('Sari', $kurir['nama']);
    }

    public function testPilihKurirMelewatiKapasitasPenuh(): void
    {
        $kurir = $this->service->pilihKurir([
            ['nama' => 'Budi', 'aktif' => true, 'beban' => 10],
            ['nama' => 'Sari', 'aktif' => true, 'beban' => 4],
        ], 10);

        $this->assertSame('Sari', $kurir['nama']);
    }

    public function testPilihKurirKosongAtauTidakTersedia(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->pilihKurir([]);
    }

    public function testPilihKurirSemuaTidakTersedia(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->pilihKurir([
            ['nama' => 'Budi', 'aktif' => false, 'beban' => 1],
            ['nama' => 'Sari', 'aktif' => true, 'beban' => 10],
        ], 10);
    }
}
