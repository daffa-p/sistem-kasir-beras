<?php

namespace Tests\Feature;

use App\Models\Beras;
use App\Models\DetailPenjualan;
use App\Models\KategoriBeras;
use App\Models\Pengguna;
use App\Models\Penjualan;
use App\Models\StatusPenjualan;
use App\Models\Supplier;
use Database\Seeders\StatusPenjualanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LaporanControllerTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $pemilik;

    private Pengguna $kasir;

    private Beras $beras;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(StatusPenjualanSeeder::class);

        $this->pemilik = $this->buatPengguna('pemilik', 'pemilik-laporan');
        $this->kasir = $this->buatPengguna('kasir', 'kasir-laporan');
        $supplier = Supplier::create(['nama_supplier' => 'Supplier Laporan']);
        $kategori = KategoriBeras::create(['nama_kategori' => 'Kategori Laporan']);
        $this->beras = Beras::create([
            'id_supplier' => $supplier->id_supplier,
            'id_kategori' => $kategori->id_kategori,
            'nama_beras' => 'Beras Laporan',
            'harga_per_kg' => 10000,
            'stok_kg' => 30,
            'status_beras' => 'aktif',
        ]);
    }

    public function test_report_filters_to_successful_sales_in_the_requested_date_range(): void
    {
        $this->buatPenjualan('Berhasil', '2026-12-10 10:00:00', 2, 20000);
        $this->buatPenjualan('Batal', '2026-12-10 11:00:00', 3, 30000);
        $this->buatPenjualan('Berhasil', '2026-12-11 10:00:00', 4, 40000);

        $response = $this->actingAs($this->pemilik)->get(route('pemilik.laporan', [
            'tanggal_mulai' => '2026-12-10',
            'tanggal_akhir' => '2026-12-10',
        ]));

        $response->assertOk()
            ->assertViewHas('ringkasan', fn ($ringkasan) => (int) $ringkasan->total_transaksi === 1
                && (float) $ringkasan->total_pendapatan === 20000.0
            )
            ->assertViewHas('totalKgTerjual', fn ($total) => (float) $total === 2.0)
            ->assertViewHas('daftarPenjualan', fn ($daftar) => $daftar->count() === 1)
            ->assertSee('Beras Laporan');
    }

    public function test_report_rejects_an_end_date_before_the_start_date(): void
    {
        $this->actingAs($this->pemilik)
            ->get(route('pemilik.laporan', [
                'tanggal_mulai' => '2026-12-11',
                'tanggal_akhir' => '2026-12-10',
            ]))
            ->assertSessionHasErrors('tanggal_akhir');
    }

    private function buatPengguna(string $role, string $username): Pengguna
    {
        return Pengguna::create([
            'nama' => ucfirst($role).' Laporan',
            'username' => $username,
            'password' => Hash::make('password-test'),
            'role' => $role,
            'status_akun' => 'aktif',
        ]);
    }

    private function buatPenjualan(string $namaStatus, string $tanggal, int $jumlahKg, int $total): Penjualan
    {
        $status = StatusPenjualan::where('nama_status', $namaStatus)->firstOrFail();
        $penjualan = Penjualan::create([
            'id_pengguna' => $this->kasir->id_pengguna,
            'id_status' => $status->id_status,
            'tanggal' => $tanggal,
            'total_harga' => $total,
        ]);

        DetailPenjualan::create([
            'id_penjualan' => $penjualan->id_penjualan,
            'id_beras' => $this->beras->id_beras,
            'jumlah_kg' => $jumlahKg,
            'harga_per_kg' => 10000,
            'subtotal' => $total,
        ]);

        return $penjualan;
    }
}
