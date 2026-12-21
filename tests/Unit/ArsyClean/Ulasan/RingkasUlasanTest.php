<?php

namespace Tests\Unit\ArsyClean\Ulasan;

use App\Services\ArsyClean\UlasanService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class RingkasUlasanTest extends TestCase
{
    private UlasanService $service;

    protected function setUp(): void
    {
        $this->service = new UlasanService();
    }

    public function testRingkasKosong(): void
    {
        $hasil = $this->service->ringkas([]);

        $this->assertSame(0.0, $hasil['rata_rata']);
        $this->assertSame(0, $hasil['jumlah']);
        $this->assertSame('belum_ada_ulasan', $hasil['kategori']);
    }

    public function testRingkasKategoriSangatMemuaskan(): void
    {
        $hasil = $this->service->ringkas([5, 5, 4]);

        $this->assertSame(4.7, $hasil['rata_rata']);
        $this->assertSame('sangat_memuaskan', $hasil['kategori']);
    }

    public function testRingkasKategoriBaikDanEvaluasi(): void
    {
        $baik = $this->service->ringkas([4, 3, 4]);
        $this->assertSame('baik', $baik['kategori']);

        $evaluasi = $this->service->ringkas([2, 3, 2]);
        $this->assertSame('perlu_evaluasi', $evaluasi['kategori']);
    }

    public function testRingkasRatingTidakValid(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->ringkas([5, 6]);
    }
}
