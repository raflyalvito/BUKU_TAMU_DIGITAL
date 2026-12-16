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
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tamu_id')->constrained('tamu')->cascadeOnDelete();
            $table->string('tujuan', 255);
            $table->enum('area_tujuan', ['Office', 'Camp', 'Area Operasional']);
            $table->string('pihak_dituju', 120);
            $table->date('tanggal_kunjungan')->index();
            $table->string('kode_qr', 64)->unique();
            $table->enum('status', ['Terdaftar', 'Disetujui', 'Ditolak', 'Selesai'])->default('Terdaftar')->index();
            $table->boolean('persetujuan_data')->default(true);
            $table->timestamp('waktu_dibuat')->useCurrent();
            $table->timestamp('waktu_selesai')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
