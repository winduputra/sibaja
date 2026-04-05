<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ekatalog_v6', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->index();
            $table->string('kode_satker')->index();
            $table->string('nama_satker')->nullable();
            $table->string('kode_penyedia')->nullable();
            $table->string('rekan_id')->nullable();
            $table->string('rup_code')->nullable()->index();
            $table->string('rup_name')->nullable();
            $table->integer('fiscal_year')->nullable();
            $table->string('funding_source')->nullable();
            $table->string('status')->nullable();
            $table->string('shipment_status')->nullable();
            $table->decimal('shipping_fee', 20, 2)->nullable();
            $table->decimal('total', 20, 2)->default(0);
            $table->integer('total_qty')->default(0);
            $table->integer('count_product')->default(0);
            $table->date('order_date')->nullable();
            $table->integer('tahun')->default(2026)->index();
            $table->timestamps();

            $table->unique(['order_id', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ekatalog_v6');
    }
};
