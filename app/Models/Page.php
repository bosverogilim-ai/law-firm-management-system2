<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $guarded = [];

    protected $casts = ['is_published'=>'boolean'];

    public function sections(){ return $this->hasMany(PageSection::class)->orderBy('sort_order'); }
    public function getRouteKeyName(){ return 'slug'; }
}
