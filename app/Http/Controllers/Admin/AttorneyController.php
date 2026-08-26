<?php

namespace App\Http\Controllers\Admin;

use App\Models\Attorney;
use App\Models\PracticeArea;
use Illuminate\Http\Request;

class AttorneyController extends CrudController
{
    protected string $model = Attorney::class;
    protected string $route = 'attorneys';
    protected string $singular = 'Attorney';
    protected string $plural = 'Attorneys';
    protected ?string $slugFrom = 'name';

    protected function columns(): array
    {
        return [
            ['field' => 'photo', 'label' => 'Photo', 'type' => 'image'],
            ['field' => 'name', 'label' => 'Name'],
            ['field' => 'title', 'label' => 'Title'],
            ['field' => 'email', 'label' => 'Email'],
            ['field' => 'is_active', 'label' => 'Active', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Full name', 'type' => 'text', 'rules' => 'required|string|max:150'],
            ['name' => 'title', 'label' => 'Title / position', 'type' => 'text'],
            ['name' => 'photo', 'label' => 'Photo', 'type' => 'image'],
            ['name' => 'email', 'label' => 'Email', 'type' => 'text'],
            ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'],
            ['name' => 'practice_areas', 'label' => 'Practice areas', 'type' => 'multiselect', 'options' => PracticeArea::pluck('title', 'id')->toArray(), 'rules' => 'nullable|array'],
            ['name' => 'excerpt', 'label' => 'Short intro', 'type' => 'textarea'],
            ['name' => 'bio', 'label' => 'Biography', 'type' => 'wysiwyg'],
            ['name' => 'linkedin', 'label' => 'LinkedIn URL', 'type' => 'text'],
            ['name' => 'twitter', 'label' => 'X (Twitter) URL', 'type' => 'text'],
            ['name' => 'instagram', 'label' => 'Instagram URL', 'type' => 'text'],
            ['name' => 'facebook', 'label' => 'Facebook URL', 'type' => 'text'],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => 'nullable|integer'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
        ];
    }

    protected function afterSave(Request $request, $record): void
    {
        $record->practiceAreas()->sync($request->input('practice_areas', []));
    }
}
