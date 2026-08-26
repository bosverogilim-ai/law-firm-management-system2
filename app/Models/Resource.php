<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    protected $guarded = [];

    protected $casts = ['is_public'=>'boolean','is_active'=>'boolean'];
public function getRouteKeyName(){ return 'slug'; }
}
