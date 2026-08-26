<?php

namespace App\Http\Controllers\Admin;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogPostController extends CrudController
{
    protected string $model = BlogPost::class;
    protected string $route = 'blog';
    protected string $singular = 'Blog Post';
    protected string $plural = 'Blog Posts';
    protected ?string $slugFrom = 'title';
    protected array $with = ['category'];

    protected function columns(): array
    {
        return [
            ['field' => 'featured_image', 'label' => 'Image', 'type' => 'image'],
            ['field' => 'title', 'label' => 'Title'],
            ['field' => 'category.name', 'label' => 'Category'],
            ['field' => 'published_at', 'label' => 'Publish Date'],
            ['field' => 'views', 'label' => 'Views'],
            ['field' => 'is_published', 'label' => 'Published', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:200'],
            ['name' => 'blog_category_id', 'label' => 'Category', 'type' => 'select', 'options' => BlogCategory::orderBy('name')->pluck('name', 'id')->toArray()],
            ['name' => 'featured_image', 'label' => 'Featured image', 'type' => 'image'],
            ['name' => 'excerpt', 'label' => 'Excerpt', 'type' => 'textarea'],
            ['name' => 'body', 'label' => 'Body', 'type' => 'wysiwyg', 'rules' => 'required|string'],
            ['name' => 'tags', 'label' => 'Tags (comma separated)', 'type' => 'text'],
            ['name' => 'seo_title', 'label' => 'SEO title', 'type' => 'text'],
            ['name' => 'seo_description', 'label' => 'SEO description', 'type' => 'textarea'],
            ['name' => 'published_at', 'label' => 'Publish date (leave empty to publish now; pick a future date/time to schedule)', 'type' => 'datetime-local'],
            ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox'],
        ];
    }

    protected function afterSave(Request $request, $record): void
    {
        $dirty = false;
        if (! $record->author_id) {
            $record->author_id = $request->user()->id;
            $dirty = true;
        }
        // Default the publish date to now when first publishing without one,
        // but never overwrite a date the editor set (so scheduling works).
        if ($record->is_published && ! $record->published_at) {
            $record->published_at = now();
            $dirty = true;
        }
        // Convert comma-separated tags string into an array (model casts back to array).
        if ($request->filled('tags') && is_string($request->input('tags'))) {
            $record->tags = collect(explode(',', $request->input('tags')))
                ->map(fn ($t) => trim($t))->filter()->values()->all();
            $dirty = true;
        }
        if ($dirty) $record->save();
    }
}
