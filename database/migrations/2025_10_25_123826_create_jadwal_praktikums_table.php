<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_praktikums', function (Blueprint $table) {
            $table->id();

            // Relasi ke Lab (hapus otomatis bila lab dihapus)
            $table->foreignId('lab_id')
                ->constrained('labs')
                ->onDelete('cascade');

            // Informasi dasar
            $table->string('mata_kuliah');
            $table->string('kelas');
            $table->string('dosen');
            $table->date('tanggal')->index();

            // Waktu pelaksanaan
            $table->time('jam_mulai');
            $table->time('jam_selesai');

            // Timestamp saat praktikum dimulai
            $table->timestamp('timestamp_mulai')->nullable();

            // Status aktif / tidak
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_praktikums');
    }
};
