<?php

namespace App\Http\Controllers\Admin;

use App\Models\PracticeArea;

class PracticeAreaController extends CrudController
{
    protected string $model = PracticeArea::class;
    protected string $route = 'practice-areas';
    protected string $singular = 'Practice Area';
    protected string $plural = 'Practice Areas';
    protected ?string $slugFrom = 'title';

    protected function columns(): array
    {
        return [
            ['field'=>'image','label'=>'Image','type'=>'image'],
            ['field'=>'title','label'=>'Title'],
            ['field'=>'icon','label'=>'Icon'],
            ['field'=>'is_featured','label'=>'Featured','type'=>'bool'],
            ['field'=>'is_active','label'=>'Active','type'=>'bool'],
        ];
    }

    /** The flaticon classes bundled with the template. */
    protected static array $availableIcons = [
        'flaticon-balance'                 => 'Balance (scales of justice)',
        'flaticon-courthouse'              => 'Courthouse',
        'flaticon-courthouse-1'            => 'Courthouse (alt)',
        'flaticon-mace'                    => 'Mace / gavel',
        'flaticon-suitcase'                => 'Briefcase',
        'flaticon-standard'                => 'Standard / banner',
        'flaticon-parents'                 => 'Family / parents',
        'flaticon-wounded'                 => 'Personal injury',
        'flaticon-thief'                   => 'Criminal',
        'flaticon-mortarboard'             => 'Education',
        'flaticon-architecture-and-city'   => 'Real estate',
        'flaticon-architecture-and-city-1' => 'Real estate (alt)',
        'flaticon-save-money'              => 'Finance / business',
        'flaticon-coin'                    => 'Coin / money',
        'flaticon-diamond'                 => 'Diamond',
        'flaticon-dog'                     => 'Pet / animal',
        'flaticon-home'                    => 'Home',
        'flaticon-home-1'                  => 'Home (alt 1)',
        'flaticon-home-2'                  => 'Home (alt 2)',
        'flaticon-home-3'                  => 'Home (alt 3)',
        'flaticon-email'                   => 'Email',
        'flaticon-support'                 => 'Support / phone',
        'flaticon-clock'                   => 'Clock',
        'flaticon-light-bulb'              => 'Idea',
        'flaticon-magnifying-glass'        => 'Search',
        'flaticon-paper-plane'             => 'Send',
        'flaticon-blocks-with-angled-cuts' => 'Quote blocks',
        'flaticon-left-quote'              => 'Left quote',
        'flaticon-play-button'             => 'Play',
        'flaticon-shopping-basket'         => 'Shopping basket',
        'flaticon-basket'                  => 'Basket',
    ];

    protected function fields(): array
    {
        return [
            ['name'=>'title','label'=>'Title','type'=>'text','rules'=>'required|string|max:200'],
            ['name'=>'icon','label'=>'Icon','type'=>'select','options'=>self::$availableIcons],
            ['name'=>'image','label'=>'Main Image (shown above body content)','type'=>'image'],
            ['name'=>'banner_image','label'=>'Page Banner Image (1920×500 recommended)','type'=>'image'],
            ['name'=>'cta_image','label'=>'Sidebar "Need Legal Help?" Image (270×306 recommended)','type'=>'image'],
            ['name'=>'excerpt','label'=>'Short excerpt','type'=>'textarea'],
            ['name'=>'body','label'=>'Body content','type'=>'wysiwyg'],
            ['name'=>'seo_title','label'=>'SEO Title','type'=>'text'],
            ['name'=>'seo_description','label'=>'SEO Description','type'=>'textarea'],
            ['name'=>'sort_order','label'=>'Sort order','type'=>'number','rules'=>'nullable|integer'],
            ['name'=>'is_featured','label'=>'Featured on homepage','type'=>'checkbox'],
            ['name'=>'is_active','label'=>'Active','type'=>'checkbox'],
        ];
    }
}
