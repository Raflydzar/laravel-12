<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
     public function detailpemesanans(): HasMany
    {
        return $this->hasMany(Detailpemesanan::class);
    }
}
