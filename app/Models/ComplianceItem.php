<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplianceItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'due_date' => 'date',
        'completed_date' => 'date',
    ];

    public function responsible()
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }
}
