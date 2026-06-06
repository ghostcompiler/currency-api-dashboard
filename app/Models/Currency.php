<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $fillable = [
        'code',
        'name',
        'country',
        'flag',
        'flag_png',
        'flag_svg',
        'symbol',
        'rate',
        'active',
    ];

    protected $casts = [
        'rate' => 'float',
        'active' => 'boolean',
    ];

    protected $hidden = [
        'id',
        'created_at',
        'updated_at',
    ];
}
