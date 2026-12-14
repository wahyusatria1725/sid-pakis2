<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wilayah extends Model
{
    protected $table = 'wilayah';
    protected $fillable = ['dusun', 'rw', 'rt', 'ketua_rt'];

    public function penduduk(): HasMany
    {
        return $this->hasMany(Penduduk::class);
    }
}