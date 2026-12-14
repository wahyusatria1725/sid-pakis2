<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanSurat extends Model
{
    protected $table = 'pengajuan_surat';
    protected $fillable = [
        'user_id', 'jenis_surat_id', 'nomor_surat', 'keperluan', 'data_tambahan',
        'lampiran_syarat', 'status', 'catatan_admin', 'tanggal_siap', 'tanggal_diambil',
    ];

    protected function casts(): array
    {
        return [
            'data_tambahan' => 'array',
            'tanggal_siap' => 'datetime',
            'tanggal_diambil' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jenisSurat(): BelongsTo
    {
        return $this->belongsTo(JenisSurat::class);
    }
}