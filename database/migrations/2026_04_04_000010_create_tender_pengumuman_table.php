<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tender_pengumuman', function (Blueprint $table) {
            $table->id();
            $table->string('kd_tender')->index();
            $table->string('kd_pkt_dce')->nullable();
            $table->string('kd_rup')->nullable()->index();
            $table->string('kd_satker')->index();
            $table->string('nama_satker')->nullable();
            $table->string('nama_paket')->nullable();
            $table->string('jenis_pengadaan')->nullable();
            $table->string('mtd_pemilihan')->nullable();
            $table->decimal('hps', 20, 2)->default(0);
            $table->decimal('pagu', 20, 2)->default(0);
            $table->string('status_tender')->nullable();
            $table->string('sumber_dana')->nullable();
            $table->date('tanggal_status')->nullable();
            $table->date('tgl_pengumuman_tender')->nullable();
            $table->integer('tahun')->default(2026)->index();
            $table->timestamps();

            $table->unique(['kd_tender', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tender_pengumuman');
    }
};
