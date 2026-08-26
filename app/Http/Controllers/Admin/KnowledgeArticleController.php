<?php

namespace App\Http\Controllers\Admin;

use App\Models\KnowledgeArticle;
use Illuminate\Http\Request;

class KnowledgeArticleController extends CrudController
{
    protected string $model = KnowledgeArticle::class;
    protected string $route = 'knowledge';
    protected string $singular = 'Knowledge Article';
    protected string $plural = 'Knowledge Base';
    protected ?string $slugFrom = 'title';

    protected function columns(): array
    {
        return [
            ['field' => 'title', 'label' => 'Title'],
            ['field' => 'category', 'label' => 'Category'],
            ['field' => 'views', 'label' => 'Views'],
            ['field' => 'is_published', 'label' => 'Published', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:200'],
            ['name' => 'category', 'label' => 'Category', 'type' => 'text'],
            ['name' => 'body', 'label' => 'Content', 'type' => 'wysiwyg', 'rules' => 'required|string'],
            ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox'],
        ];
    }

    protected function afterSave(Request $request, $record): void
    {
        if (! $record->author_id) {
            $record->update(['author_id' => $request->user()->id]);
        }
    }
}
