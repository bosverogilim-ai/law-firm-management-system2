<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $guarded = [];

    public function branch(){ return $this->belongsTo(Branch::class); }
    public function head(){ return $this->belongsTo(User::class, 'head_id'); }
    public function tasks(){ return $this->hasMany(Task::class); }
}
