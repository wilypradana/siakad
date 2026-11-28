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
        Schema::table('jadwal_ujian_kertas', function (Blueprint $table) {
            $table->string('kode_mapel', 30)->nullable()->after('nama_mapel');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_ujian_kertas', function (Blueprint $table) {
            $table->dropColumn('kode_mapel');
        });
    }
};
