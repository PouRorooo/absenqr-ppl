<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gurus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nip', 30)->unique()->nullable();
            $table->timestamps();
        });

        Schema::create('tahun_ajarans', function (Blueprint $table) {
            $table->id();
            $table->string('tahun', 20); // contoh: 2026 / 2027
            $table->enum('semester', ['Ganjil', 'Genap'])->default('Ganjil');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->enum('status', ['Aktif', 'Arsip'])->default('Aktif');
            $table->timestamps();
        });

        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajarans')->cascadeOnDelete();
            $table->foreignId('wali_kelas_id')->nullable()->constrained('gurus')->nullOnDelete();
            $table->string('nama_kelas', 20); // contoh: VII A
            $table->enum('tingkat', ['VII', 'VIII', 'IX']);
            $table->enum('status', ['Aktif', 'Arsip'])->default('Aktif');
            $table->timestamps();
        });

        // Pivot guru mengampu banyak kelas
        Schema::create('guru_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guru_id')->constrained('gurus')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['guru_id', 'kelas_id']);
        });

        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->string('nis', 20)->unique();
            $table->string('nisn', 15)->unique();
            $table->string('nama');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('nama_wali');
            $table->string('whatsapp_wali', 20);
            $table->enum('status', ['Aktif', 'Lulus', 'Pindah', 'Tinggal Kelas'])->default('Aktif');
            $table->timestamps();
        });

        Schema::create('kartu_qrs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->unique()->constrained('siswas')->cascadeOnDelete();
            $table->string('kode_qr')->unique(); // contoh: SMPN2-2607001
            $table->timestamp('tanggal_dibuat')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kartu_qrs');
        Schema::dropIfExists('siswas');
        Schema::dropIfExists('guru_kelas');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('tahun_ajarans');
        Schema::dropIfExists('gurus');
    }
};
