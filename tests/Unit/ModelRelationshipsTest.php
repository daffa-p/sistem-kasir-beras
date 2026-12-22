<?php

namespace Tests\Unit;

use App\Models\Beras;
use App\Models\DetailPenjualan;
use App\Models\KategoriBeras;
use App\Models\MetodePembayaran;
use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Models\Penjualan;
use App\Models\RiwayatStok;
use App\Models\StatusPenjualan;
use App\Models\Struk;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Relation;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    public function test_supplier_and_category_have_many_rice_products(): void
    {
        $this->assertRelation((new Supplier)->beras(), HasMany::class, Beras::class, 'id_supplier');
        $this->assertRelation((new KategoriBeras)->beras(), HasMany::class, Beras::class, 'id_kategori');
    }

    public function test_rice_products_reference_master_data_and_have_sales_and_stock_history(): void
    {
        $beras = new Beras;

        $this->assertRelation($beras->supplier(), BelongsTo::class, Supplier::class, 'id_supplier');
        $this->assertRelation($beras->kategoriBeras(), BelongsTo::class, KategoriBeras::class, 'id_kategori');
        $this->assertRelation($beras->detailPenjualan(), HasMany::class, DetailPenjualan::class, 'id_beras');
        $this->assertRelation($beras->riwayatStok(), HasMany::class, RiwayatStok::class, 'id_beras');
    }

    public function test_users_and_sales_expose_their_expected_relationships(): void
    {
        $pengguna = new Pengguna;
        $penjualan = new Penjualan;

        $this->assertRelation($pengguna->penjualan(), HasMany::class, Penjualan::class, 'id_pengguna');
        $this->assertRelation($pengguna->riwayatStok(), HasMany::class, RiwayatStok::class, 'id_pengguna');
        $this->assertRelation($penjualan->pengguna(), BelongsTo::class, Pengguna::class, 'id_pengguna');
        $this->assertRelation($penjualan->statusPenjualan(), BelongsTo::class, StatusPenjualan::class, 'id_status');
        $this->assertRelation($penjualan->detailPenjualan(), HasMany::class, DetailPenjualan::class, 'id_penjualan');
        $this->assertRelation($penjualan->pembayaran(), HasOne::class, Pembayaran::class, 'id_penjualan');
        $this->assertRelation($penjualan->struk(), HasMany::class, Struk::class, 'id_penjualan');
    }

    public function test_stock_history_receipt_and_payment_relations_are_mapped(): void
    {
        $riwayatStok = new RiwayatStok;
        $struk = new Struk;
        $pembayaran = new Pembayaran;
        $metodePembayaran = new MetodePembayaran;
        $statusPenjualan = new StatusPenjualan;

        $this->assertRelation($riwayatStok->beras(), BelongsTo::class, Beras::class, 'id_beras');
        $this->assertRelation($riwayatStok->pengguna(), BelongsTo::class, Pengguna::class, 'id_pengguna');
        $this->assertRelation($struk->penjualan(), BelongsTo::class, Penjualan::class, 'id_penjualan');
        $this->assertRelation($pembayaran->penjualan(), BelongsTo::class, Penjualan::class, 'id_penjualan');
        $this->assertRelation($pembayaran->metodePembayaran(), BelongsTo::class, MetodePembayaran::class, 'id_metode');
        $this->assertRelation($metodePembayaran->pembayaran(), HasMany::class, Pembayaran::class, 'id_metode');
        $this->assertRelation($statusPenjualan->penjualan(), HasMany::class, Penjualan::class, 'id_status');
    }

    private function assertRelation(
        Relation $relation,
        string $relationType,
        string $relatedType,
        string $foreignKey,
    ): void {
        $this->assertInstanceOf($relationType, $relation);
        $this->assertSame($relatedType, get_class($relation->getRelated()));
        $this->assertSame($foreignKey, $relation->getForeignKeyName());
    }
}
