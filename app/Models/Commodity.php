<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commodity extends Model
{
    // Nama tabel di database (pastikan sesuai)
    protected $table = 'commodities';

    // Kolom yang boleh diisi lewat perintah 'new Commodity([...])'
    protected $fillable = [
        'name',
        'description',
        'is_active'
    ];
}
