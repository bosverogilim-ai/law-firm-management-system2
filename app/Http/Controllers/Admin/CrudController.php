<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Uploads;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Generic, config-driven CRUD controller for admin content modules.
 * Subclasses define the model, labels, list columns and form fields.
 */
abstract class CrudController extends Controller
{
    /** Eloquent model class. */
    protected string $model;

    /** Route name prefix, e.g. "practice-areas" -> admin.practice-areas.*  */
    protected string $route;

    /** Human labels. */
    protected string $singular = 'Item';
    protected string $plural = 'Items';

    /** Columns shown on the index table. */
    abstract protected function columns(): array;

    /** Form fields. */
    abstract protected function fields(): array;

    /** Optional: auto-generate a slug from this field. */
    protected ?string $slugFrom = null;

    /** Eager loads for index. */
    protected array $with = [];

    public function index(Request $request)
    {
        $query = ($this->model)::query()->with($this->with);

        if ($search = $request->get('q')) {
            $searchable = $this->searchable();
            $query->where(function ($w) use ($search, $searchable) {
                foreach ($searchable as $col) {
                    $w->orWhere($col, 'like', "%{$search}%");
                }
            });
        }

        $records = $query->latest()->paginate(15)->withQueryString();

        return view('admin.crud.index', $this->viewData([
            'records' => $records,
            'columns' => $this->columns(),
        ]));
    }

    public function create()
    {
        return view('admin.crud.form', $this->viewData([
            'record' => new $this->model,
            'fields' => $this->fields(),
            'mode'   => 'create',
        ]));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data = $this->handleFiles($request, $data);
        $data = $this->applySlug($data, $request);

        $record = ($this->model)::create($data);
        $this->afterSave($request, $record);

        return redirect()->route("admin.{$this->route}.index")
            ->with('success', "{$this->singular} created successfully.");
    }

    public function edit($id)
    {
        $record = $this->resolveRecord($id);
        return view('admin.crud.form', $this->viewData([
            'record' => $record,
            'fields' => $this->fields(),
            'mode'   => 'edit',
        ]));
    }

    public function update(Request $request, $id)
    {
        $record = $this->resolveRecord($id);
        $data = $this->validateData($request, $record);
        $data = $this->handleFiles($request, $data, $record);
        $data = $this->applySlug($data, $request, $record);

        $record->update($data);
        $this->afterSave($request, $record);

        return redirect()->route("admin.{$this->route}.index")
            ->with('success', "{$this->singular} updated successfully.");
    }

    public function destroy($id)
    {
        $this->resolveRecord($id)->delete();
        return back()->with('success', "{$this->singular} deleted.");
    }

    /**
     * Resolve a record by the model's route key (slug, id, etc.).
     * Falls back to primary key lookup so id-based models still work.
     */
    protected function resolveRecord($key)
    {
        $modelClass = $this->model;
        $instance = new $modelClass;
        $routeKey = $instance->getRouteKeyName();

        return $modelClass::where($routeKey, $key)->first()
            ?? $modelClass::findOrFail($key);
    }

    // --------------- helpers ---------------

    protected function searchable(): array
    {
        return collect($this->columns())->pluck('field')
            ->filter(fn ($f) => ! str_contains($f, '.'))->values()->all();
    }

    protected function validateData(Request $request, $record = null): array
    {
        $rules = [];
        foreach ($this->fields() as $field) {
            $type = $field['type'] ?? 'text';
            if ($type === 'image') {
                $rules[$field['name']] = $field['rules'] ?? Uploads::imageRules();
            } elseif ($type === 'file') {
                $rules[$field['name']] = $field['rules'] ?? Uploads::documentRules(5120);
            } else {
                $rules[$field['name']] = $field['rules'] ?? 'nullable';
            }
        }
        $data = $request->validate($rules);

        // normalise checkboxes
        foreach ($this->fields() as $field) {
            if (($field['type'] ?? '') === 'checkbox') {
                $data[$field['name']] = $request->boolean($field['name']);
            }
        }

        // Coerce empty string numbers to 0 (DB columns like sort_order are NOT NULL).
        foreach ($this->fields() as $field) {
            if (($field['type'] ?? '') === 'number'
                && array_key_exists($field['name'], $data)
                && ($data[$field['name']] === '' || $data[$field['name']] === null)) {
                $data[$field['name']] = 0;
            }
        }

        // Strip relationship fields (multiselect) — the controller's afterSave()
        // hook will sync them via the actual model relation, not as a column.
        foreach ($this->fields() as $field) {
            if (($field['type'] ?? '') === 'multiselect') {
                unset($data[$field['name']]);
            }
        }

        return $data;
    }

    protected function handleFiles(Request $request, array $data, $record = null): array
    {
        foreach ($this->fields() as $field) {
            $type = $field['type'] ?? 'text';
            if (in_array($type, ['image', 'file'], true)) {
                $name = $field['name'];
                if (! $request->hasFile($name)) {
                    unset($data[$name]); // keep existing
                    continue;
                }
                // Images get downscaled on the way in; other files are stored as-is.
                $data[$name] = $type === 'image'
                    ? Uploads::storeOptimisedImage($request->file($name), "uploads/{$this->route}")
                    : $request->file($name)->store("uploads/{$this->route}", 'public');
            }
        }
        return $data;
    }

    protected function applySlug(array $data, Request $request, $record = null): array
    {
        if ($this->slugFrom && isset($data[$this->slugFrom])) {
            if (empty($record) || empty($record->slug) || $request->filled('slug')) {
                $base = $request->filled('slug') ? $request->get('slug') : $data[$this->slugFrom];
                $slug = Str::slug($base);
                // ensure unique
                $i = 1;
                $orig = $slug;
                while (($this->model)::where('slug', $slug)->when($record, fn ($q) => $q->where('id', '!=', $record->id))->exists()) {
                    $slug = $orig . '-' . $i++;
                }
                $data['slug'] = $slug;
            }
        }
        return $data;
    }

    /** Hook for relations (e.g. sync pivot). */
    protected function afterSave(Request $request, $record): void
    {
    }

    protected function viewData(array $extra): array
    {
        return array_merge([
            'route'    => $this->route,
            'singular' => $this->singular,
            'plural'   => $this->plural,
        ], $extra);
    }
}
