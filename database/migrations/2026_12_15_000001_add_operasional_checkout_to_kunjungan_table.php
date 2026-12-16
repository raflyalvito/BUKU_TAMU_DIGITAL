<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kunjungan', function (Blueprint $table) {
            $table->timestamp('waktu_keluar_operasional')->nullable()->after('waktu_dibuat');
            $table->foreignId('petugas_keluar_operasional_id')->nullable()->after('waktu_keluar_operasional')
                ->constrained('users')->nullOnDelete();
            $table->foreignId('petugas_selesai_id')->nullable()->after('waktu_selesai')
                ->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('kunjungan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('petugas_keluar_operasional_id');
            $table->dropConstrainedForeignId('petugas_selesai_id');
            $table->dropColumn('waktu_keluar_operasional');
        });
    }
};
