<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('swakelola', function (Blueprint $table) {
            $table->id();
            $table->string('kd_swakelola_pct')->index();
            $table->string('kd_pkt_dce')->nullable();
            $table->string('kd_rup')->nullable()->index();
            $table->string('kd_satker')->index();
            $table->string('kd_satker_str')->nullable();
            $table->string('nama_satker')->nullable();
            $table->string('nama_paket')->nullable();
            $table->decimal('pagu', 20, 2)->default(0);
            $table->decimal('nilai_pdn_pct', 20, 2)->default(0);
            $table->decimal('nilai_umk_pct', 20, 2)->default(0);
            $table->decimal('total_realisasi', 20, 2)->default(0);
            $table->string('status_swakelola_pct')->nullable();
            $table->string('status_swakelola_pct_ket')->nullable();
            $table->string('sumber_dana')->nullable();
            $table->string('tipe_swakelola_nama')->nullable();
            $table->integer('tahun')->default(2026)->index();
            $table->timestamps();

            $table->unique(['kd_swakelola_pct', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('swakelola');
    }
};
