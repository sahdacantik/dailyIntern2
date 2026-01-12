<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kuota_magangs', function (Blueprint $table) {
            $table->id();
            $table->string('bulan'); // format YYYY-MM
            $table->integer('kuota_maksimal')->default(60); // masing2 kategori 30
            $table->integer('jumlah_terisi')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kuota_magangs');
    }
};
