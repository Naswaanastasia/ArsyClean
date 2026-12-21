<?php

namespace Tests\Unit\ArsyClean\Pesanan;

use App\Services\ArsyClean\KalkulatorPesananService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class HitungTagihanPesananTest extends TestCase
{
    private KalkulatorPesananService $service;

    protected function setUp(): void
    {
        $this->service = new KalkulatorPesananService();
    }

    public function testHitungTagihanPositive(): void
    {
        $this->assertSame(35000, $this->service->hitungTotal(3.5, 10000, false));
    }

    public function testHitungTagihanNegativeBeratNolAtauMinus(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->hitungTotal(0, 10000);
    }

    public function testHitungTagihanEdgeMinimumSatuKgDanAntarJemput(): void
    {
        $this->assertSame(20000, $this->service->hitungTotal(0.4, 10000, true, 10000));
    }
}
