<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProsesKenaikan extends Model
{
    protected $fillable = [
        'tahun_ajaran_lama_id',
        'tahun_ajaran_baru_id',
        'operator_id',
        'backup_id',
        'status',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'processed_at' => 'datetime',
        ];
    }

    public function tahunAjaranLama(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_lama_id');
    }

    public function tahunAjaranBaru(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_baru_id');
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function pengecualianSiswas(): HasMany
    {
        return $this->hasMany(PengecualianSiswa::class);
    }
}
