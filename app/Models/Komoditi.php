<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komoditi extends Model
{
    protected $table = 'commodities';
    protected $primaryKey = 'id';

    protected $fillable = [
        'kode',
        'nama',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
