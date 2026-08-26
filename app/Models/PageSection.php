<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    protected $guarded = [];

    protected $casts = ['extra'=>'array','is_active'=>'boolean'];
public function page(){ return $this->belongsTo(Page::class); }

    /** Sections for a page, keyed by section_key and ordered. */
    public static function forPage(string $pageKey)
    {
        return static::where('page_key', $pageKey)->orderBy('sort_order')->get()->keyBy('section_key');
    }

    /** Read a value from the extra JSON bag with a fallback. */
    public function extra(string $key, $default = null)
    {
        return data_get($this->extra, $key, $default);
    }
}
