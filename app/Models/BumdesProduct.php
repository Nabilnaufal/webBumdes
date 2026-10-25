<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BumdesProduct extends Model
{
    protected $guarded = [];

    protected $casts = [
        'harga' => 'integer',
    ];
}
