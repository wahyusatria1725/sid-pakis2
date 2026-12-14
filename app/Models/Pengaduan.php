<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';
    protected $fillable = [
        'kode_tiket', 'user_id', 'tipe_identitas', 'nama_pelapor', 'nik_pelapor',
        'nik_hash', 'no_wa_pelapor', 'kategori', 'judul', 'isi_laporan', 'lokasi',
        'foto_bukti', 'status', 'tanggapan_admin', 'foto_tindak_lanjut', 'tanggal_selesai',
    ];

    protected function casts(): array
    {
        return ['tanggal_selesai' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}