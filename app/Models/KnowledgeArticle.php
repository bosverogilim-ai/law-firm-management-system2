<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KnowledgeArticle extends Model
{
    protected $guarded = [];

    protected $casts = ['tags'=>'array','is_published'=>'boolean'];

    public function author(){ return $this->belongsTo(User::class, 'author_id'); }
    public function getRouteKeyName(){ return 'slug'; }
}
