<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    protected $guarded = [];

    protected $casts = ['due_at'=>'datetime','completed'=>'boolean'];
public function user(){ return $this->belongsTo(User::class); }
    public function followable(){ return $this->morphTo(); }
}
