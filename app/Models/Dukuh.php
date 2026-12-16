<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dukuh extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_dukuh',
        'label_zona',
        'kepala_dusun',
        'cakupan_rw',
        'cakupan_rt',
        'jumlah_kk',
        'jumlah_jiwa',
        'foto_gapura',
        'rasio_foto',
        'deskripsi',
        'urutan',
    ];
}