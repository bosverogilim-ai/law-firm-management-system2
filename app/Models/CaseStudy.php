<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseStudy extends Model
{
    protected $guarded = [];

    protected $casts = ['case_date'=>'date','is_featured'=>'boolean','is_active'=>'boolean'];

    public function practiceArea(){ return $this->belongsTo(PracticeArea::class); }
    public function getRouteKeyName(){ return 'slug'; }
}
