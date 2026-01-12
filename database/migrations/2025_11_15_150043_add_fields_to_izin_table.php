<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('kuota_magangs', function (Blueprint $table) {
        $table->string('bukti')->nullable();
        $table->text('keterangan')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kuota_magangs', function (Blueprint $table) {
        $table->dropColumn(['bukti', 'keterangan']);
    });
    }
};
