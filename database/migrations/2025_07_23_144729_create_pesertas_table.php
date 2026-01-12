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
        Schema::create('pesertas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('universitas');
            $table->string('prodi');
            $table->enum('kategori', ['kuliah', 'sekolah']);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('status')->check("status IN ('aktif', 'nonaktif', 'sedang_magang', 'selesai', 'pending',)");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesertas');
    }
};
