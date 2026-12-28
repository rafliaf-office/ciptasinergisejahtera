<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuperTrashItem extends Model
{
    protected $table = 'super_trash_items';
    protected $primaryKey = 'trash_id';
    protected $guarded = [];

    protected $casts = [
        'deleted_at' => 'datetime',
        'expires_at' => 'datetime',
    ];
}
