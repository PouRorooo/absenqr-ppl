<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Absensi extends Model
{
    protected $fillable = [
        'siswa_id',
        'guru_id',
        'tahun_ajaran_id',
        'tanggal',
        'status',
        'jam_masuk',
        'metode',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function riwayatKoreksis(): HasMany
    {
        return $this->hasMany(RiwayatKoreksi::class);
    }

    public function notifikasiWhatsapps(): HasMany
    {
        return $this->hasMany(NotifikasiWhatsapp::class);
    }
}
