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
        // Jadwal harian peserta magang
        Schema::create('jadwal_magang', function (Blueprint $table) {
            $table->id();
            
            // 💡 PERBAIKAN: Gunakan foreignId()
            $table->foreignId('peserta_id')
                  ->constrained('pesertas') // Merujuk ke tabel 'pesertas'
                  ->onDelete('cascade');
            
            $table->date('tanggal');
            $table->string('kegiatan');
            $table->timestamps();
        });

        // Alokasi jadwal per bulan untuk peserta
        Schema::create('jadwal_bulanan', function (Blueprint $table) {
            $table->id();
            
            // 💡 PERBAIKAN: Gunakan foreignId()
            $table->foreignId('peserta_id')
                  ->constrained('pesertas') // Merujuk ke tabel 'pesertas'
                  ->onDelete('cascade');
            
            $table->integer('bulan'); // contoh: 1 = Januari
            $table->integer('tahun');
            $table->enum('kategori', ['sekolah', 'kuliah']);
            $table->timestamps();
        });

        // Kuota per bulan
        Schema::create('kuota_jadwal', function (Blueprint $table) {
            $table->id();
            $table->integer('bulan');
            $table->integer('tahun');
            $table->enum('kategori', ['sekolah', 'kuliah']);
            $table->integer('jumlah_peserta')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_magang');
        Schema::dropIfExists('jadwal_bulanan');
        Schema::dropIfExists('kuota_jadwal');
    }
};