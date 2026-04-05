<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_satker', function (Blueprint $table) {
            $table->id();
            $table->string('kd_satker')->index();
            $table->string('nama_satker')->nullable();
            $table->text('tahun_aktif')->nullable();
            $table->integer('tahun_filter')->default(2026)->index();
            $table->timestamps();

            $table->unique(['kd_satker', 'tahun_filter']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_satker');
    }
};
