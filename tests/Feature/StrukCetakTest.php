<?php

namespace Tests\Feature;

use App\Models\Beras;
use App\Models\DetailPenjualan;
use App\Models\KategoriBeras;
use App\Models\MetodePembayaran;
use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Models\Penjualan;
use App\Models\StatusPenjualan;
use App\Models\Struk;
use App\Models\Supplier;
use Database\Seeders\MetodePembayaranSeeder;
use Database\Seeders\StatusPenjualanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StrukCetakTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $kasir;

    private Beras $beras;

    private Penjualan $penjualan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            MetodePembayaranSeeder::class,
            StatusPenjualanSeeder::class,
        ]);

        $this->kasir = Pengguna::create([
            'nama' => 'Kasir Struk',
            'username' => 'kasir-struk',
            'password' => Hash::make('password-test'),
            'role' => 'kasir',
            'status_akun' => 'aktif',
        ]);

        $supplier = Supplier::create(['nama_supplier' => 'Supplier Struk']);
        $kategori = KategoriBeras::create(['nama_kategori' => 'Kategori Struk']);
        $this->beras = Beras::create([
            'id_supplier' => $supplier->id_supplier,
            'id_kategori' => $kategori->id_kategori,
            'nama_beras' => 'Beras Struk',
            'harga_per_kg' => 12000,
            'stok_kg' => 5,
            'status_beras' => 'aktif',
        ]);
        $this->penjualan = $this->buatPenjualan('Berhasil');
    }

    public function test_opening_receipt_and_transaction_history_does_not_log_a_print(): void
    {
        $this->actingAs($this->kasir)
            ->get(route('kasir.struk', $this->penjualan->id_penjualan))
            ->assertOk()
            ->assertSee(route('kasir.struk.cetak', $this->penjualan->id_penjualan));

        $this->get(route('kasir.riwayat'))
            ->assertOk()
            ->assertSee(route('kasir.struk', $this->penjualan->id_penjualan));

        $this->assertDatabaseCount('struk', 0);
    }

    public function test_print_action_and_reprint_each_create_a_timestamped_record(): void
    {
        $route = route('kasir.struk.cetak', $this->penjualan->id_penjualan);

        $this->actingAs($this->kasir)->post($route)
            ->assertRedirect(route('kasir.struk', $this->penjualan->id_penjualan))
            ->assertSessionHas('cetak_otomatis', true);

        $this->get(route('kasir.struk', $this->penjualan->id_penjualan))
            ->assertOk()
            ->assertSee('window.print()');

        $this->post($route)->assertRedirect(route('kasir.struk', $this->penjualan->id_penjualan));

        $this->assertDatabaseCount('struk', 2);
        $this->assertNotNull(Struk::firstOrFail()->tanggal_cetak);
    }

    public function test_non_successful_sale_cannot_be_printed_or_logged(): void
    {
        $penjualanBatal = $this->buatPenjualan('Batal');

        $this->actingAs($this->kasir)
            ->get(route('kasir.struk', $penjualanBatal->id_penjualan))
            ->assertNotFound();

        $this->post(route('kasir.struk.cetak', $penjualanBatal->id_penjualan))
            ->assertNotFound();

        $this->assertDatabaseCount('struk', 0);
    }

    private function buatPenjualan(string $namaStatus): Penjualan
    {
        $status = StatusPenjualan::where('nama_status', $namaStatus)->firstOrFail();
        $penjualan = Penjualan::create([
            'id_pengguna' => $this->kasir->id_pengguna,
            'id_status' => $status->id_status,
            'tanggal' => now(),
            'total_harga' => 12000,
        ]);

        DetailPenjualan::create([
            'id_penjualan' => $penjualan->id_penjualan,
            'id_beras' => $this->beras->id_beras,
            'jumlah_kg' => 1,
            'harga_per_kg' => 12000,
            'subtotal' => 12000,
        ]);
        Pembayaran::create([
            'id_penjualan' => $penjualan->id_penjualan,
            'id_metode' => MetodePembayaran::where('nama_metode', 'Tunai')->value('id_metode'),
            'jumlah_bayar' => 12000,
            'uang_kembali' => 0,
            'status_pembayaran' => 'Lunas',
            'tanggal_bayar' => now(),
        ]);

        return $penjualan;
    }
}
