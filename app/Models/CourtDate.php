<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourtDate extends Model
{
    protected $guarded = [];

    protected $casts = ['hearing_at'=>'datetime'];
public function matter(){ return $this->belongsTo(Matter::class); }
}
