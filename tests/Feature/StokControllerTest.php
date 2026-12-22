<?php

namespace Tests\Feature;

use App\Models\Beras;
use App\Models\KategoriBeras;
use App\Models\Pengguna;
use App\Models\RiwayatStok;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StokControllerTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $admin;

    private Beras $beras;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Pengguna::create([
            'nama' => 'Admin Stok',
            'username' => 'admin-stok',
            'password' => Hash::make('password-test'),
            'role' => 'admin',
            'status_akun' => 'aktif',
        ]);

        $supplier = Supplier::create(['nama_supplier' => 'Supplier Stok']);
        $kategori = KategoriBeras::create(['nama_kategori' => 'Kategori Stok']);
        $this->beras = Beras::create([
            'id_supplier' => $supplier->id_supplier,
            'id_kategori' => $kategori->id_kategori,
            'nama_beras' => 'Beras Stok',
            'harga_per_kg' => 10000,
            'stok_kg' => 5,
            'status_beras' => 'aktif',
        ]);
    }

    public function test_stock_changes_record_correct_before_and_after_values(): void
    {
        $this->actingAs($this->admin)->post(route('admin.stok.sesuaikan'), [
            'id_beras' => $this->beras->id_beras,
            'jenis_perubahan' => 'masuk',
            'jumlah_kg' => 5,
            'keterangan' => 'Penerimaan stok',
        ])->assertRedirect(route('admin.stok.index'));

        $this->post(route('admin.stok.sesuaikan'), [
            'id_beras' => $this->beras->id_beras,
            'jenis_perubahan' => 'keluar',
            'jumlah_kg' => 2,
            'keterangan' => 'Stok rusak',
        ])->assertRedirect(route('admin.stok.index'));

        $this->post(route('admin.stok.sesuaikan'), [
            'id_beras' => $this->beras->id_beras,
            'jenis_perubahan' => 'penyesuaian',
            'stok_target' => 6,
            'keterangan' => 'Koreksi stok fisik',
        ])->assertRedirect(route('admin.stok.index'));

        $riwayat = RiwayatStok::orderBy('id_riwayat_stok')->get();

        $this->assertSame(['masuk', 'keluar', 'penyesuaian'], $riwayat->pluck('jenis_perubahan')->all());
        $this->assertSame('5.00', $riwayat[0]->stok_sebelum);
        $this->assertSame('10.00', $riwayat[0]->stok_sesudah);
        $this->assertSame('10.00', $riwayat[1]->stok_sebelum);
        $this->assertSame('8.00', $riwayat[1]->stok_sesudah);
        $this->assertSame('8.00', $riwayat[2]->stok_sebelum);
        $this->assertSame('6.00', $riwayat[2]->stok_sesudah);
        $this->assertSame('6.00', $this->beras->fresh()->stok_kg);
    }

    public function test_invalid_stock_out_and_missing_reason_preserve_stock_and_history(): void
    {
        $this->actingAs($this->admin)->post(route('admin.stok.sesuaikan'), [
            'id_beras' => $this->beras->id_beras,
            'jenis_perubahan' => 'keluar',
            'jumlah_kg' => 6,
            'keterangan' => 'Pengeluaran terlalu banyak',
        ])->assertSessionHasErrors('stok');

        $this->post(route('admin.stok.sesuaikan'), [
            'id_beras' => $this->beras->id_beras,
            'jenis_perubahan' => 'masuk',
            'jumlah_kg' => 1,
        ])->assertSessionHasErrors('keterangan');

        $this->assertSame('5.00', $this->beras->fresh()->stok_kg);
        $this->assertDatabaseCount('riwayat_stok', 0);
    }
}
