<?php

namespace Tests\Feature;

use App\Models\Beras;
use App\Models\DetailPenjualan;
use App\Models\KategoriBeras;
use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Models\Penjualan;
use App\Models\RiwayatStok;
use App\Models\Supplier;
use Database\Seeders\MetodePembayaranSeeder;
use Database\Seeders\StatusPenjualanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class PenjualanServiceTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $kasir;

    private Supplier $supplier;

    private KategoriBeras $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            StatusPenjualanSeeder::class,
            MetodePembayaranSeeder::class,
        ]);

        $this->kasir = Pengguna::create([
            'nama' => 'Kasir Test',
            'username' => 'kasir-test',
            'password' => Hash::make('password-test'),
            'role' => 'kasir',
            'status_akun' => 'aktif',
        ]);
        $this->supplier = Supplier::create(['nama_supplier' => 'Supplier Test']);
        $this->kategori = KategoriBeras::create(['nama_kategori' => 'Kategori Test']);
    }

    public function test_multi_item_sale_uses_database_prices_and_records_stock_history(): void
    {
        $berasPertama = $this->buatBeras('Beras Premium', 10000, 5);
        $berasKedua = $this->buatBeras('Beras Medium', 12500, 4);

        $response = $this->actingAs($this->kasir)->post(route('kasir.transaksi.store'), [
            'items' => [
                ['id_beras' => $berasPertama->id_beras, 'jumlah_kg' => 1.5, 'harga_per_kg' => 1],
                ['id_beras' => $berasKedua->id_beras, 'jumlah_kg' => 2, 'harga_per_kg' => 1],
            ],
            'metode_pembayaran' => 'Tunai',
            'jumlah_bayar' => 50000,
        ]);

        $penjualan = Penjualan::firstOrFail();

        $response->assertRedirect(route('kasir.struk', $penjualan->id_penjualan));
        $this->assertSame('40000.00', $penjualan->total_harga);
        $this->assertDatabaseCount('detail_penjualan', 2);
        $this->assertDatabaseHas('detail_penjualan', [
            'id_beras' => $berasPertama->id_beras,
            'harga_per_kg' => '10000.00',
            'subtotal' => '15000.00',
        ]);
        $this->assertSame('10000.00', $penjualan->pembayaran->uang_kembali);
        $this->assertSame('3.50', $berasPertama->fresh()->stok_kg);
        $this->assertSame('2.00', $berasKedua->fresh()->stok_kg);
        $this->assertDatabaseCount('riwayat_stok', 2);
    }

    public function test_transfer_and_qris_accept_exact_total_and_reject_other_amounts(): void
    {
        $beras = $this->buatBeras('Beras Tunai Digital', 20000, 10);

        foreach (['Transfer', 'QRIS'] as $metode) {
            $this->actingAs($this->kasir)->post(route('kasir.transaksi.store'), [
                'items' => [['id_beras' => $beras->id_beras, 'jumlah_kg' => 1]],
                'metode_pembayaran' => $metode,
                'jumlah_bayar' => 20001,
            ])->assertSessionHasErrors('jumlah_bayar');

            $this->actingAs($this->kasir)->post(route('kasir.transaksi.store'), [
                'items' => [['id_beras' => $beras->id_beras, 'jumlah_kg' => 1]],
                'metode_pembayaran' => $metode,
                'jumlah_bayar' => 20000,
            ])->assertRedirect();
        }

        $this->assertDatabaseCount('penjualan', 2);
        $this->assertDatabaseCount('riwayat_stok', 2);
        $this->assertSame('8.00', $beras->fresh()->stok_kg);
    }

    public function test_insufficient_stock_does_not_create_any_transaction_data(): void
    {
        $beras = $this->buatBeras('Stok Terbatas', 15000, 1);

        $this->actingAs($this->kasir)->post(route('kasir.transaksi.store'), [
            'items' => [['id_beras' => $beras->id_beras, 'jumlah_kg' => 2]],
            'metode_pembayaran' => 'Tunai',
            'jumlah_bayar' => 30000,
        ])->assertSessionHasErrors('items');

        $this->assertDatabaseCount('penjualan', 0);
        $this->assertDatabaseCount('detail_penjualan', 0);
        $this->assertDatabaseCount('pembayaran', 0);
        $this->assertDatabaseCount('riwayat_stok', 0);
        $this->assertSame('1.00', $beras->fresh()->stok_kg);
    }

    public function test_inactive_beras_cannot_be_sold(): void
    {
        $beras = $this->buatBeras('Beras Nonaktif', 15000, 5, 'nonaktif');

        $this->actingAs($this->kasir)->post(route('kasir.transaksi.store'), [
            'items' => [['id_beras' => $beras->id_beras, 'jumlah_kg' => 1]],
            'metode_pembayaran' => 'Tunai',
            'jumlah_bayar' => 15000,
        ])->assertSessionHasErrors('items');

        $this->assertDatabaseCount('penjualan', 0);
        $this->assertSame('5.00', $beras->fresh()->stok_kg);
    }

    public function test_payment_write_failure_rolls_back_sale_details_stock_and_history(): void
    {
        $beras = $this->buatBeras('Beras Rollback', 15000, 5);
        $event = 'eloquent.creating: ' . Pembayaran::class;
        Event::listen($event, static function (): void {
            throw new RuntimeException('Simulated payment persistence failure.');
        });

        $this->withoutExceptionHandling();

        try {
            $this->actingAs($this->kasir)->post(route('kasir.transaksi.store'), [
                'items' => [['id_beras' => $beras->id_beras, 'jumlah_kg' => 2]],
                'metode_pembayaran' => 'Tunai',
                'jumlah_bayar' => 30000,
            ]);

            $this->fail('Expected the simulated payment failure to be raised.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulated payment persistence failure.', $exception->getMessage());
        } finally {
            Event::forget($event);
        }

        $this->assertDatabaseCount('penjualan', 0);
        $this->assertDatabaseCount('detail_penjualan', 0);
        $this->assertDatabaseCount('pembayaran', 0);
        $this->assertDatabaseCount('riwayat_stok', 0);
        $this->assertSame('5.00', $beras->fresh()->stok_kg);
    }

    private function buatBeras(
        string $nama,
        int $hargaPerKg,
        int $stokKg,
        string $status = 'aktif',
    ): Beras {
        return Beras::create([
            'id_supplier' => $this->supplier->id_supplier,
            'id_kategori' => $this->kategori->id_kategori,
            'nama_beras' => $nama,
            'harga_per_kg' => $hargaPerKg,
            'stok_kg' => $stokKg,
            'status_beras' => $status,
        ]);
    }
}
