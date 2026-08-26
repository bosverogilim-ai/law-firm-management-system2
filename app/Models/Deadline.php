<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deadline extends Model
{
    protected $guarded = [];

    protected $casts = ['due_at'=>'datetime','completed'=>'boolean'];

    public function matter(){ return $this->belongsTo(Matter::class); }
    public function assignedTo(){ return $this->belongsTo(User::class, 'assigned_to'); }
}
