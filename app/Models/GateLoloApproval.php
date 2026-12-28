<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GateLoloApproval extends Model
{
    protected $table = 'gate_lolo_approvals';
    protected $primaryKey = 'approval_id';
    protected $guarded = [];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'used_at' => 'datetime',
    ];
}
