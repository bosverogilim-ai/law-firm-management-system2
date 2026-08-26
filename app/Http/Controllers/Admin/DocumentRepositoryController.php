<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentVersion;
use App\Models\Matter;
use App\Support\PrivateFiles;
use App\Support\Uploads;
use Illuminate\Http\Request;

class DocumentRepositoryController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'all'); // all, templates, precedents, matter

        $query = Document::with('matter', 'uploader')->latest();
        if ($filter === 'templates') {
            $query->where('is_template', true);
        } elseif ($filter === 'precedents') {
            $query->where('is_precedent', true);
        }
        if ($search = $request->get('q')) {
            $query->where('title', 'like', "%{$search}%");
        }

        return view('admin.documents.index', [
            'documents' => $query->paginate(20)->withQueryString(),
            'filter'    => $filter,
            'matters'   => Matter::pluck('title', 'id'),
            'counts'    => [
                'all'        => Document::count(),
                'templates'  => Document::where('is_template', true)->count(),
                'precedents' => Document::where('is_precedent', true)->count(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'     => 'required|string|max:200',
            'category'  => 'nullable|string|max:100',
            'matter_id' => 'nullable|exists:matters,id',
            'type'      => 'required|in:general,template,precedent',
            'file'      => Uploads::documentRules(10240, required: true),
        ]);

        $file = $request->file('file');
        Document::create([
            'matter_id'    => $data['matter_id'] ?? null,
            'uploaded_by'  => auth()->id(),
            'title'        => $data['title'],
            'category'     => $data['category'] ?? $data['type'],
            'file_path'    => PrivateFiles::store($file, 'uploads/repository'),
            'file_type'    => $file->getClientOriginalExtension(),
            'file_size'    => $file->getSize(),
            'is_template'  => $data['type'] === 'template',
            'is_precedent' => $data['type'] === 'precedent',
            'is_private'   => true,
        ]);

        return back()->with('success', 'Document added to the repository.');
    }

    public function history(Document $document)
    {
        $document->load(['versions.uploader', 'uploader']);
        return view('admin.documents.history', compact('document'));
    }

    public function uploadVersion(Request $request, Document $document)
    {
        $request->validate([
            'file' => Uploads::documentRules(10240, required: true),
            'change_note' => 'nullable|string|max:500',
        ]);

        // Archive the current file as a version snapshot
        DocumentVersion::create([
            'document_id' => $document->id,
            'version'     => $document->version,
            'file_path'   => $document->file_path,
            'file_size'   => $document->file_size,
            'uploaded_by' => $document->uploaded_by,
            'change_note' => 'Previous version',
        ]);

        $file = $request->file('file');
        $document->update([
            'file_path'   => PrivateFiles::store($file, 'uploads/repository'),
            'file_type'   => $file->getClientOriginalExtension(),
            'file_size'   => $file->getSize(),
            'version'     => $document->version + 1,
            'uploaded_by' => auth()->id(),
        ]);

        // Record the new version too, with the change note
        DocumentVersion::create([
            'document_id' => $document->id,
            'version'     => $document->version,
            'file_path'   => $document->file_path,
            'file_size'   => $document->file_size,
            'uploaded_by' => auth()->id(),
            'change_note' => $request->get('change_note') ?: 'New version uploaded',
        ]);

        return redirect()->route('admin.documents.history', $document)
            ->with('success', "New version (v{$document->version}) uploaded.");
    }

    public function downloadVersion(DocumentVersion $version)
    {
        return PrivateFiles::download($version->file_path);
    }

    public function download(Document $document)
    {
        return PrivateFiles::download($document->file_path, $document->title);
    }

    public function destroy(Document $document)
    {
        $document->delete();
        return back()->with('success', 'Document removed.');
    }
}
