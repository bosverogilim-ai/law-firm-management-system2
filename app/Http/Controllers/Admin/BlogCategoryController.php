<?php

namespace App\Http\Controllers\Admin;

use App\Models\BlogCategory;

class BlogCategoryController extends CrudController
{
    protected string $model = BlogCategory::class;
    protected string $route = 'blog.categories';
    protected string $singular = 'Blog Category';
    protected string $plural = 'Blog Categories';
    protected ?string $slugFrom = 'name';

    protected function columns(): array
    {
        return [
            ['field' => 'name', 'label' => 'Name'],
            ['field' => 'slug', 'label' => 'Slug'],
            ['field' => 'posts_count', 'label' => 'Posts'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Category name', 'type' => 'text', 'rules' => 'required|string|max:120'],
        ];
    }

    public function index(\Illuminate\Http\Request $request)
    {
        $query = BlogCategory::withCount('posts');
        if ($s = $request->get('q')) {
            $query->where('name', 'like', "%{$s}%");
        }
        $records = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.crud.index', $this->viewData([
            'records' => $records,
            'columns' => $this->columns(),
        ]));
    }
}
