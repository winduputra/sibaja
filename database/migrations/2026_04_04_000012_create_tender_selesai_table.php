<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tender_selesai', function (Blueprint $table) {
            $table->id();
            $table->string('kd_tender')->index();
            $table->string('kd_paket')->nullable();
            $table->string('kd_rup_paket')->nullable()->index();
            $table->string('nama_satker')->nullable();
            $table->decimal('hps', 20, 2)->default(0);
            $table->decimal('pagu', 20, 2)->default(0);
            $table->decimal('nilai_kontrak', 20, 2)->default(0);
            $table->decimal('nilai_negosiasi', 20, 2)->default(0);
            $table->decimal('nilai_penawaran', 20, 2)->default(0);
            $table->decimal('nilai_terkoreksi', 20, 2)->default(0);
            $table->decimal('nilai_pdn_kontrak', 20, 2)->default(0);
            $table->decimal('nilai_umk_kontrak', 20, 2)->default(0);
            $table->integer('tahun')->default(2026)->index();
            $table->timestamps();

            $table->unique(['kd_tender', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tender_selesai');
    }
};
