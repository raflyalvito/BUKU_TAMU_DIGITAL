<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kunjungan', function (Blueprint $table) {
            $table->string('area_awal', 40)->nullable()->after('area_tujuan');
            $table->string('catatan_pengalihan', 255)->nullable()->after('area_awal');
        });
    }

    public function down(): void
    {
        Schema::table('kunjungan', function (Blueprint $table) {
            $table->dropColumn(['area_awal', 'catatan_pengalihan']);
        });
    }
};
