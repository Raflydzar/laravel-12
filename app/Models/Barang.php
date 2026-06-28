<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $fillable = ['nama_barang','deskripsi', 'harga', 'stok', 'foto'];

     public function detailpemesanans(): HasMany
    {
        return $this->hasMany(Detailpemesanan::class);
    }
}
