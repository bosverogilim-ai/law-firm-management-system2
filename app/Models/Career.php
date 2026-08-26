<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    protected $guarded = [];

    protected $casts = ['closing_date'=>'date','is_open'=>'boolean'];

    public function applications(){ return $this->hasMany(JobApplication::class); }
    public function getRouteKeyName(){ return 'slug'; }
}
