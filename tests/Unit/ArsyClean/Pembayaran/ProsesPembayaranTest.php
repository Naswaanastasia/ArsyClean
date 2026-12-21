<?php

namespace Tests\Unit\ArsyClean\Pembayaran;

use App\Services\ArsyClean\GatewayPembayaranInterface;
use App\Services\ArsyClean\LayananPembayaranService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class ProsesPembayaranTest extends TestCase
{
    public function testProsesPembayaranBerhasilDenganMock(): void
    {
        $gateway = $this->createMock(GatewayPembayaranInterface::class);
        $gateway->expects($this->once())
            ->method('bayar')
            ->with('INV-001', 50000, 'qris')
            ->willReturn([
                'status' => 'berhasil',
                'referensi' => 'QR-999',
            ]);

        $service = new LayananPembayaranService($gateway);
        $hasil = $service->proses('INV-001', 50000, 'qris');

        $this->assertSame('berhasil', $hasil['status']);
        $this->assertSame('QR-999', $hasil['referensi']);
    }

    public function testProsesPembayaranKodeKosong(): void
    {
        $gateway = $this->createMock(GatewayPembayaranInterface::class);
        $gateway->expects($this->never())->method('bayar');

        $service = new LayananPembayaranService($gateway);

        $this->expectException(InvalidArgumentException::class);
        $service->proses('   ', 50000, 'qris');
    }

    public function testProsesPembayaranNominalTidakValid(): void
    {
        $gateway = $this->createMock(GatewayPembayaranInterface::class);
        $service = new LayananPembayaranService($gateway);

        $this->expectException(InvalidArgumentException::class);
        $service->proses('INV-002', 0, 'transfer');
    }

    public function testProsesPembayaranMetodeTidakValid(): void
    {
        $gateway = $this->createMock(GatewayPembayaranInterface::class);
        $service = new LayananPembayaranService($gateway);

        $this->expectException(InvalidArgumentException::class);
        $service->proses('INV-003', 25000, 'ewallet_asing');
    }
}
