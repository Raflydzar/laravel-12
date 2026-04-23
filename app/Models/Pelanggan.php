<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    public function pemesanans(): HasMany
    {
        return $this->hasMany(Pemesanan::class);
    }
}
