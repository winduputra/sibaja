<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ekatalog_v5', function (Blueprint $table) {
            $table->id();
            $table->string('kd_paket')->index();
            $table->string('kd_rup')->nullable()->index();
            $table->string('satker_id')->nullable()->index();
            $table->string('nama_satker')->nullable();
            $table->string('nama_paket')->nullable();
            $table->string('kode_anggaran')->nullable();
            $table->string('nama_sumber_dana')->nullable();
            $table->string('paket_status_str')->nullable();
            $table->integer('tahun_anggaran')->nullable();
            $table->integer('jml_jenis_produk')->default(0);
            $table->decimal('harga_satuan', 20, 2)->default(0);
            $table->decimal('ongkos_kirim', 20, 2)->default(0);
            $table->decimal('total_harga', 20, 2)->default(0);
            $table->integer('tahun')->default(2026)->index();
            $table->timestamps();

            $table->unique(['kd_paket', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ekatalog_v5');
    }
};
