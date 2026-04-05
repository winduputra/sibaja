<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nontender_kontrak', function (Blueprint $table) {
            $table->id();
            $table->string('kd_nontender')->index();
            $table->string('kd_satker')->index();
            $table->string('nama_satker')->nullable();
            $table->string('nama_paket')->nullable();
            $table->string('jenis_kontrak')->nullable();
            $table->string('mtd_pengadaan')->nullable();
            $table->string('bentuk_usaha_penyedia')->nullable();
            $table->string('kota_kontrak')->nullable();
            $table->decimal('nilai_kontrak', 20, 2)->default(0);
            $table->decimal('nilai_pdn_kontrak', 20, 2)->default(0);
            $table->decimal('nilai_umk_kontrak', 20, 2)->default(0);
            $table->string('no_sppbj')->nullable();
            $table->string('status_kontrak')->nullable();
            $table->date('tgl_kontrak')->nullable();
            $table->boolean('apakah_addendum')->default(false);
            $table->integer('tahun')->default(2026)->index();
            $table->timestamps();

            $table->unique(['kd_nontender', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nontender_kontrak');
    }
};
