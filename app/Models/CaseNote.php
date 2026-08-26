<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseNote extends Model
{
    protected $guarded = [];

    protected $casts = ['is_private'=>'boolean'];

    public function matter(){ return $this->belongsTo(Matter::class); }
    public function user(){ return $this->belongsTo(User::class); }
}
