<?php

namespace Tests\Unit;

use App\Contracts\Services\StrategiPembayaranInterface;
use App\Services\Pembayaran\PembayaranNonTunaiStrategy;
use App\Services\Pembayaran\PembayaranTunaiStrategy;
use App\Services\Pembayaran\StrategiPembayaranResolver;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class StrategiPembayaranTest extends TestCase
{
    public function test_tunai_strategy_returns_change_and_rejects_underpayment(): void
    {
        $strategi = new PembayaranTunaiStrategy;

        $this->assertSame(2500.0, $strategi->validasiDanHitungKembalian(10000, 12500));
        $this->expectException(ValidationException::class);
        $strategi->validasiDanHitungKembalian(10000, 9999);
    }

    public function test_non_cash_strategy_requires_the_exact_total(): void
    {
        $strategi = new PembayaranNonTunaiStrategy;

        $this->assertSame(0.0, $strategi->validasiDanHitungKembalian(10000, 10000));
        $this->expectException(ValidationException::class);
        $strategi->validasiDanHitungKembalian(10000, 10001);
    }

    public function test_resolver_can_select_substitutable_payment_strategies(): void
    {
        $resolver = new StrategiPembayaranResolver;

        $this->assertInstanceOf(StrategiPembayaranInterface::class, $resolver->resolve('Tunai'));
        $this->assertInstanceOf(StrategiPembayaranInterface::class, $resolver->resolve('Transfer'));
        $this->assertInstanceOf(StrategiPembayaranInterface::class, $resolver->resolve('QRIS'));
        $this->assertSame(
            $resolver->resolve('Transfer'),
            $resolver->resolve('QRIS'),
        );
    }
}
