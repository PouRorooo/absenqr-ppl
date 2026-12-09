<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanWhatsapp extends Model
{
    protected $fillable = [
        'otomatis',
        'kirim_wali_murid',
        'kirim_salinan_wali_kelas',
        'status_dikirim',
        'nama_pengirim',
        'template_pesan',
    ];

    protected function casts(): array
    {
        return [
            'otomatis' => 'boolean',
            'kirim_wali_murid' => 'boolean',
            'kirim_salinan_wali_kelas' => 'boolean',
            'status_dikirim' => 'array',
        ];
    }
}
