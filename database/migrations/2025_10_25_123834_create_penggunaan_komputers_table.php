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
        Schema::create('penggunaan_komputers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('komputer_id')->constrained()->onDelete('cascade');
            $table->foreignId('mahasiswa_id')->constrained()->onDelete('cascade');
            $table->foreignId('jadwal_praktikum_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('jenis_penggunaan', ['praktikum', 'mandiri']);
            $table->text('alasan')->nullable();
            $table->timestamp('waktu_mulai');
            $table->timestamp('waktu_selesai')->nullable();
            $table->integer('durasi_menit')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penggunaan_komputers');
    }
};
