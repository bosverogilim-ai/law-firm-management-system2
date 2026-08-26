<?php

namespace App\Http\Controllers\Admin;

use App\Models\Resource;

class ResourceController extends CrudController
{
    protected string $model = Resource::class;
    protected string $route = 'resources';
    protected string $singular = 'Resource';
    protected string $plural = 'Resources';
    protected ?string $slugFrom = 'title';

    protected function columns(): array
    {
        return [
            ['field'=>'title','label'=>'Title'],
            ['field'=>'category','label'=>'Category'],
            ['field'=>'downloads','label'=>'Downloads'],
            ['field'=>'is_active','label'=>'Active','type'=>'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name'=>'title','label'=>'Title','type'=>'text','rules'=>'required|string|max:200'],
            ['name'=>'category','label'=>'Category','type'=>'text'],
            ['name'=>'description','label'=>'Description','type'=>'textarea'],
            ['name'=>'file','label'=>'File (pdf/doc)','type'=>'file','rules'=>\App\Support\Uploads::documentRules(10240)],
            ['name'=>'is_public','label'=>'Public download','type'=>'checkbox'],
            ['name'=>'is_active','label'=>'Active','type'=>'checkbox'],
        ];
    }
    protected function handleFiles(\Illuminate\Http\Request $request, array $data, $record = null): array
    {
        if ($request->hasFile('file')) {
            $f = $request->file('file');
            $data['file_path'] = $f->store('uploads/resources', 'public');
            $data['file_type'] = $f->getClientOriginalExtension();
            $data['file_size'] = $f->getSize();
        }
        unset($data['file']);
        return $data;
    }
}
