<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tender_kontrak', function (Blueprint $table) {
            $table->id();
            $table->string('kd_tender')->index();
            $table->string('kd_satker')->index();
            $table->string('nama_satker')->nullable();
            $table->string('nama_paket')->nullable();
            $table->string('jenis_kontrak')->nullable();
            $table->decimal('nilai_kontrak', 20, 2)->default(0);
            $table->decimal('nilai_pdn_kontrak', 20, 2)->default(0);
            $table->decimal('nilai_umk_kontrak', 20, 2)->default(0);
            $table->string('status_kontrak')->nullable();
            $table->integer('tahun')->default(2026)->index();
            $table->timestamps();

            $table->unique(['kd_tender', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tender_kontrak');
    }
};
