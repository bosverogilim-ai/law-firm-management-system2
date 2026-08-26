<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $guarded = [];

    protected $casts = ['is_published'=>'boolean','published_at'=>'datetime'];
public function author(){ return $this->belongsTo(User::class, 'created_by'); }
}
