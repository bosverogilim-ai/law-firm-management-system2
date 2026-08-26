<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attorney extends Model
{
    protected $guarded = [];

    protected $casts = ['education'=>'array','experience'=>'array','is_active'=>'boolean'];

    public function user(){ return $this->belongsTo(User::class); }
    public function practiceAreas(){ return $this->belongsToMany(PracticeArea::class); }
    public function getRouteKeyName(){ return 'slug'; }
}
