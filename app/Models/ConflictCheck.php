<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConflictCheck extends Model
{
    protected $guarded = [];

    protected $casts = ['results'=>'array','conflict_found'=>'boolean'];
public function checkedBy(){ return $this->belongsTo(User::class, 'checked_by'); }
}
