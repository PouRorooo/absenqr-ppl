<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengecualianSiswa extends Model
{
    protected $fillable = [
        'proses_kenaikan_id',
        'siswa_id',
        'status',
        'kelas_tujuan_id',
    ];

    public function prosesKenaikan(): BelongsTo
    {
        return $this->belongsTo(ProsesKenaikan::class);
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function kelasTujuan(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_tujuan_id');
    }
}
