<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->addIndexes();
        $this->addMySqlCheckConstraints();
    }

    public function down(): void
    {
        $this->dropMySqlCheckConstraints();
        $this->dropIndexes();
    }

    private function addIndexes(): void
    {
        Schema::table('beras', fn (Blueprint $table) => $table->index(
            ['status_beras', 'nama_beras'],
            'beras_status_nama_index',
        ));
        Schema::table('penjualan', fn (Blueprint $table) => $table->index(
            ['tanggal', 'id_status'],
            'penjualan_tanggal_status_index',
        ));
        Schema::table('riwayat_stok', fn (Blueprint $table) => $table->index(
            ['tanggal', 'id_beras'],
            'riwayat_stok_tanggal_beras_index',
        ));
    }

    private function dropIndexes(): void
    {
        Schema::table('riwayat_stok', fn (Blueprint $table) => $table->dropIndex(
            'riwayat_stok_tanggal_beras_index',
        ));
        Schema::table('penjualan', fn (Blueprint $table) => $table->dropIndex(
            'penjualan_tanggal_status_index',
        ));
        Schema::table('beras', fn (Blueprint $table) => $table->dropIndex(
            'beras_status_nama_index',
        ));
    }

    private function addMySqlCheckConstraints(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach ($this->checkConstraints() as $table => $constraints) {
            foreach ($constraints as $name => $expression) {
                DB::statement("ALTER TABLE {$table} ADD CONSTRAINT {$name} CHECK ({$expression})");
            }
        }
    }

    private function dropMySqlCheckConstraints(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach ($this->checkConstraints() as $table => $constraints) {
            foreach ($constraints as $name => $expression) {
                DB::statement("ALTER TABLE {$table} DROP CHECK {$name}");
            }
        }
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function checkConstraints(): array
    {
        return [
            'beras' => $this->berasConstraints(),
            'penjualan' => $this->penjualanConstraints(),
            'detail_penjualan' => $this->detailPenjualanConstraints(),
            'pembayaran' => $this->pembayaranConstraints(),
        ];
    }

    private function berasConstraints(): array
    {
        return [
            'chk_beras_harga_positive' => 'harga_per_kg > 0',
            'chk_beras_stok_non_negative' => 'stok_kg >= 0',
        ];
    }

    private function penjualanConstraints(): array
    {
        return ['chk_penjualan_total_non_negative' => 'total_harga >= 0'];
    }

    private function detailPenjualanConstraints(): array
    {
        return [
            'chk_detail_jumlah_positive' => 'jumlah_kg > 0',
            'chk_detail_harga_positive' => 'harga_per_kg > 0',
            'chk_detail_subtotal_non_negative' => 'subtotal >= 0',
        ];
    }

    private function pembayaranConstraints(): array
    {
        return [
            'chk_pembayaran_jumlah_non_negative' => 'jumlah_bayar >= 0',
            'chk_pembayaran_kembalian_non_negative' => 'uang_kembali >= 0',
        ];
    }
};
