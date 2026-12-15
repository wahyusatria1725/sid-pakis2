<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    use HasFactory;

    protected $table = 'sekolahs';

    protected $fillable = [
        'nama_sekolah',
        'jenjang',
        'status',
        'npsn',
        'alamat',
        'kepala_sekolah',
        'jumlah_siswa',
        'jumlah_guru',
        'foto',
        'keterangan',
    ];
}