<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Detailpemesanan extends Model
{
     public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class);
    }

     public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }
}
