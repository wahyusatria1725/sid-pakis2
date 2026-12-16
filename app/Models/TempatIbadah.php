<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempatIbadah extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_tempat',
        'jenis',
        'lokasi_dukuh',
        'pengurus',
        'tahun_berdiri',
        'kapasitas',
        'foto',
        'rasio_foto',
        'keterangan',
        'urutan',
    ];
}