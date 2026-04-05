<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pencatatan_nontender', function (Blueprint $table) {
            $table->id();
            $table->string('kd_nontender_pct')->index();
            $table->string('kd_paket_dce')->nullable();
            $table->string('kd_rup_paket')->nullable()->index();
            $table->string('kd_satker')->index();
            $table->string('nama_satker')->nullable();
            $table->string('nama_paket')->nullable();
            $table->string('jenis_realisasi')->nullable();
            $table->string('dok_realisasi')->nullable();
            $table->string('ket_realisasi', 2000)->nullable();
            $table->decimal('nilai_realisasi', 20, 2)->default(0);
            $table->decimal('pagu', 20, 2)->default(0);
            $table->integer('tahun')->default(2026)->index();
            $table->timestamps();

            $table->unique(['kd_nontender_pct', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pencatatan_nontender');
    }
};
