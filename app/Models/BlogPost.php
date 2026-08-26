<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $guarded = [];

    protected $casts = ['tags'=>'array','is_published'=>'boolean','published_at'=>'datetime'];

    public function category(){ return $this->belongsTo(BlogCategory::class, 'blog_category_id'); }
    public function author(){ return $this->belongsTo(User::class, 'author_id'); }
    /** Published AND not future-scheduled. */
    public function scopePublished($q){
        return $q->where('is_published', true)
                 ->where(function($q){
                     $q->whereNull('published_at')->orWhere('published_at', '<=', now());
                 });
    }
    public function scopeScheduled($q){
        return $q->where('is_published', true)->where('published_at', '>', now());
    }
    public function getIsScheduledAttribute(): bool {
        return $this->is_published && $this->published_at && $this->published_at->isFuture();
    }
    public function getRouteKeyName(){ return 'slug'; }
}
