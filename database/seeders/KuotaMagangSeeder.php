<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KuotaMagangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tahun = Carbon::now()->year;

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $formatBulan = sprintf("%04d-%02d", $tahun, $bulan);

            // bikin 2 kategori: kuliah & sekolah
            foreach (['kuliah', 'sekolah'] as $kategori) {
                DB::table('kuota_magangs')->insert([
                    'bulan' => $formatBulan,
                    'kategori' => $kategori,
                    'kuota_maksimal' => 50, // default
                    'jumlah_terisi' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
