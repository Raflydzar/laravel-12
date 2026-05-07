<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemesanan extends Model
{
    protected $fillable = ['id_pelanggan', 'tanggal'];

     public function detailpemesanans(): HasMany
    {
        return $this->hasMany(Detailpemesanan::class, 'id_pelanggan');
    }

     public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }
}
