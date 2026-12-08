<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = ['nama', 'kode', 'warna', 'deskripsi'];

    /**
     * Daftar barang yang termasuk dalam kategori ini.
     */
    public function barang(): HasMany
    {
        return $this->hasMany(Barang::class);
    }
}
