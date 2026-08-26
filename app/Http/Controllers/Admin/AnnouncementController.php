<?php

namespace App\Http\Controllers\Admin;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends CrudController
{
    protected string $model = Announcement::class;
    protected string $route = 'announcements';
    protected string $singular = 'Announcement';
    protected string $plural = 'Announcements';

    protected function columns(): array
    {
        return [
            ['field' => 'title', 'label' => 'Title'],
            ['field' => 'audience', 'label' => 'Audience'],
            ['field' => 'is_published', 'label' => 'Published', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => 'required|string|max:200'],
            ['name' => 'body', 'label' => 'Message', 'type' => 'wysiwyg', 'rules' => 'required|string'],
            ['name' => 'audience', 'label' => 'Audience', 'type' => 'select', 'options' => ['all' => 'Everyone', 'staff' => 'Staff', 'lawyers' => 'Lawyers', 'clients' => 'Clients']],
            ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox'],
        ];
    }

    protected function afterSave(Request $request, $record): void
    {
        if (! $record->created_by) {
            $record->update(['created_by' => $request->user()->id, 'published_at' => $record->is_published ? now() : null]);
        }
    }
}
