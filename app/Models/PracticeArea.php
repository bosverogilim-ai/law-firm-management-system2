<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PracticeArea extends Model
{
    protected $guarded = [];

    protected $casts = ['is_active'=>'boolean','is_featured'=>'boolean'];

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * The homepage grid: whatever the admin ticked as "Featured on homepage".
     *
     * Falls back to every active area when nothing is flagged, so the section
     * can never render empty on a fresh install.
     */
    public function scopeForHomepage(Builder $q): Builder
    {
        $hasFeatured = static::query()->where('is_active', true)->where('is_featured', true)->exists();

        return $q->active()->when($hasFeatured, fn ($w) => $w->where('is_featured', true));
    }

    public function attorneys(){ return $this->belongsToMany(Attorney::class); }
    public function caseStudies(){ return $this->hasMany(CaseStudy::class); }
    public function matters(){ return $this->hasMany(Matter::class); }
    public function getRouteKeyName(){ return 'slug'; }
}
