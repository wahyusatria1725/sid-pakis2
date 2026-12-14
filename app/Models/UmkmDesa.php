<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UmkmDesa extends Model
{
    protected $table = 'umkm_desa';
    protected $fillable = ['nama_usaha', 'pemilik', 'kategori', 'deskripsi', 'no_wa', 'alamat_dusun', 'foto_produk'];
}