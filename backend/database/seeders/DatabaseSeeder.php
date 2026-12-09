<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\KartuQr;
use App\Models\Kelas;
use App\Models\PengaturanWhatsapp;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Operator (sesuai prototype frontend)
        User::updateOrCreate(
            ['username' => 'rina.wulandari'],
            [
                'name' => 'Rina Wulandari',
                'email' => 'rina.wulandari@sekolah.sch.id',
                'password' => Hash::make('operator123'),
                'role' => 'operator',
                'no_whatsapp' => '081234567800',
                'jenis_kelamin' => 'P',
                'status' => 'Aktif',
            ]
        );

        // 2. Akun Guru (sesuai prototype frontend)
        $guruUser = User::updateOrCreate(
            ['email' => 'budi.santoso@sekolah.sch.id'],
            [
                'name' => 'Budi Santoso',
                'username' => 'budi.santoso',
                'password' => Hash::make('guru12345'),
                'role' => 'guru',
                'no_whatsapp' => '081234567811',
                'jenis_kelamin' => 'L',
                'status' => 'Aktif',
            ]
        );

        $guru = Guru::updateOrCreate(
            ['user_id' => $guruUser->id],
            ['nip' => '197805122005011003']
        );

        // 3. Tahun Ajaran Aktif
        $tahunAjaran = TahunAjaran::updateOrCreate(
            ['tahun' => '2026 / 2027', 'semester' => 'Ganjil'],
            [
                'tanggal_mulai' => '2026-07-13',
                'tanggal_selesai' => '2027-06-30',
                'status' => 'Aktif',
            ]
        );

        // 4. Kelas Awal
        $kelasViiA = Kelas::updateOrCreate(
            ['tahun_ajaran_id' => $tahunAjaran->id, 'nama_kelas' => 'VII A'],
            [
                'wali_kelas_id' => $guru->id,
                'tingkat' => 'VII',
                'status' => 'Aktif',
            ]
        );

        $kelasViiB = Kelas::updateOrCreate(
            ['tahun_ajaran_id' => $tahunAjaran->id, 'nama_kelas' => 'VII B'],
            ['tingkat' => 'VII', 'status' => 'Aktif']
        );

        $kelasViiiA = Kelas::updateOrCreate(
            ['tahun_ajaran_id' => $tahunAjaran->id, 'nama_kelas' => 'VIII A'],
            ['tingkat' => 'VIII', 'status' => 'Aktif']
        );

        $guru->kelasDiampu()->syncWithoutDetaching([$kelasViiA->id, $kelasViiB->id, $kelasViiiA->id]);

        // 5. Data Siswa Contoh + Kartu QR
        $students = [
            ['2607001', '0132456701', 'Aditya Pratama', 'L', 'Budi Pratama', '081234567801', $kelasViiA->id],
            ['2607002', '0132456702', 'Aisyah Putri Ramadhani', 'P', 'Ahmad Ramadhani', '085723458902', $kelasViiA->id],
            ['2607003', '0132456703', 'Bagas Dwi Saputra', 'L', 'Hendra Saputra', '081345678903', $kelasViiA->id],
            ['2607004', '0132456704', 'Citra Ayu Lestari', 'P', 'Sri Lestari', '082156789004', $kelasViiA->id],
            ['2508001', '0122456705', 'Dimas Rizky Maulana', 'L', 'Agus Maulana', '085667890105', $kelasViiiA->id],
        ];

        foreach ($students as $s) {
            $siswa = Siswa::updateOrCreate(
                ['nisn' => $s[1]],
                [
                    'nis' => $s[0],
                    'nama' => $s[2],
                    'jenis_kelamin' => $s[3],
                    'nama_wali' => $s[4],
                    'whatsapp_wali' => $s[5],
                    'kelas_id' => $s[6],
                    'status' => 'Aktif',
                ]
            );

            KartuQr::updateOrCreate(
                ['siswa_id' => $siswa->id],
                ['kode_qr' => 'SMPN2-' . $siswa->nis]
            );
        }

        // 6. Pengaturan WhatsApp Default
        if (PengaturanWhatsapp::count() === 0) {
            PengaturanWhatsapp::create([
                'otomatis' => true,
                'kirim_wali_murid' => true,
                'kirim_salinan_wali_kelas' => false,
                'status_dikirim' => ['Hadir', 'Sakit', 'Izin', 'Dispensasi', 'Alpa'],
                'nama_pengirim' => 'SMP Negeri 2 Kwadungan',
                'template_pesan' => 'Yth. Bapak/Ibu orang tua {nama_siswa}, Absensi {nama_siswa} kelas {kelas} pada {tanggal} tercatat {status}. Jam masuk: {jam_masuk}. Terima kasih. SMP Negeri 2 Kwadungan',
            ]);
        }
    }
}
