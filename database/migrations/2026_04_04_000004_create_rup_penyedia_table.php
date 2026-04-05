<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rup_penyedia', function (Blueprint $table) {
            $table->id();
            $table->string('kd_rup')->index();
            $table->string('kd_satker')->index();
            $table->string('nama_satker')->nullable();
            $table->string('nama_paket')->nullable();
            $table->string('jenis_pengadaan')->nullable();
            $table->string('metode_pengadaan')->nullable();
            $table->decimal('pagu', 20, 2)->default(0);
            $table->string('tipe_paket')->nullable();
            $table->string('uraian_pekerjaan', 2000)->nullable();
            $table->date('tgl_pengumuman_paket')->nullable();
            $table->date('tgl_awal_pemilihan')->nullable();
            $table->date('tgl_akhir_pemilihan')->nullable();
            $table->date('tgl_awal_kontrak')->nullable();
            $table->date('tgl_akhir_kontrak')->nullable();
            $table->integer('tahun')->default(2026)->index();
            $table->timestamps();

            $table->unique(['kd_rup', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rup_penyedia');
    }
};
