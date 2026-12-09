<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('guru_id')->nullable()->constrained('gurus')->nullOnDelete();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajarans')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('status', ['Hadir', 'Sakit', 'Izin', 'Dispensasi', 'Alpa']);
            $table->time('jam_masuk')->nullable();
            $table->enum('metode', ['Scan QR', 'Manual'])->default('Scan QR');
            $table->string('keterangan', 250)->nullable();
            $table->timestamps();

            $table->unique(['siswa_id', 'tanggal']);
        });

        Schema::create('riwayat_koreksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('absensi_id')->constrained('absensis')->cascadeOnDelete();
            $table->foreignId('guru_id')->nullable()->constrained('gurus')->nullOnDelete();
            $table->enum('status_lama', ['Hadir', 'Sakit', 'Izin', 'Dispensasi', 'Alpa']);
            $table->enum('status_baru', ['Hadir', 'Sakit', 'Izin', 'Dispensasi', 'Alpa']);
            $table->string('alasan');
            $table->timestamp('waktu')->useCurrent();
            $table->timestamps();
        });

        Schema::create('pengaturan_whatsapps', function (Blueprint $table) {
            $table->id();
            $table->boolean('otomatis')->default(true);
            $table->boolean('kirim_wali_murid')->default(true);
            $table->boolean('kirim_salinan_wali_kelas')->default(false);
            $table->json('status_dikirim')->nullable(); // ["Hadir", "Sakit", "Izin", "Dispensasi", "Alpa"]
            $table->string('nama_pengirim')->default('SMP Negeri 2 Kwadungan');
            $table->text('template_pesan');
            $table->timestamps();
        });

        Schema::create('notifikasi_whatsapps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('absensi_id')->constrained('absensis')->cascadeOnDelete();
            $table->text('pesan');
            $table->string('nomor_tujuan', 20);
            $table->enum('status_kirim', ['Menunggu', 'Terkirim', 'Gagal'])->default('Menunggu');
            $table->string('keterangan')->nullable();
            $table->timestamp('waktu_kirim')->nullable();
            $table->timestamps();
        });

        Schema::create('proses_kenaikans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_lama_id')->constrained('tahun_ajarans')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_baru_id')->constrained('tahun_ajarans')->cascadeOnDelete();
            $table->foreignId('operator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('backup_id')->nullable();
            $table->enum('status', ['Selesai', 'Dibatalkan'])->default('Selesai');
            $table->timestamp('processed_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('pengecualian_siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proses_kenaikan_id')->constrained('proses_kenaikans')->cascadeOnDelete();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->enum('status', ['Tinggal kelas', 'Pindah/Keluar']);
            $table->foreignId('kelas_tujuan_id')->nullable()->constrained('kelas')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengecualian_siswas');
        Schema::dropIfExists('proses_kenaikans');
        Schema::dropIfExists('notifikasi_whatsapps');
        Schema::dropIfExists('pengaturan_whatsapps');
        Schema::dropIfExists('riwayat_koreksis');
        Schema::dropIfExists('absensis');
    }
};
