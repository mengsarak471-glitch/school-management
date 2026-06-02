<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Folder;
use App\Models\Subject;
use App\Http\Requests\StoreFolderRequest;
use App\Http\Requests\StoreDocumentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ResourcesController extends Controller
{
    /* ─────────────────────────────────────────
     |  DASHBOARD & INDEX
     * ───────────────────────────────────────── */
    public function index(Request $request)
    {
        $folderId = $request->input('folder_id');
        $search   = $request->input('search');
        $type     = $request->input('type');

        // Current folder
        $currentFolder = $folderId ? Folder::with(['parent', 'children', 'subject'])->findOrFail($folderId) : null;

        // Sub-folders
        $folders = Folder::with(['subject', 'documents'])
            ->withCount('documents')
            ->when($folderId, fn($q) => $q->where('parent_id', $folderId), fn($q) => $q->whereNull('parent_id'))
            ->orderBy('sort_order')
            ->get();

        // Documents in current folder
        $docQuery = Document::with(['uploader', 'folder'])
            ->when($folderId, fn($q) => $q->where('folder_id', $folderId))
            ->when(!$folderId && !$search, fn($q) => $q->whereNull('folder_id'))
            ->when($search, fn($q) => $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%"))
            ->when($type, fn($q) => $q->where('file_type', $type))
            ->orderBy('created_at', 'desc');

        $documents = $docQuery->paginate(20)->withQueryString();

        // Stats
        $stats = [
            'total_folders'   => Folder::count(),
            'total_documents' => Document::count(),
            'total_downloads' => Document::sum('download_count'),
            'recent_uploads'  => Document::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        $subjects     = Subject::active()->orderBy('name')->get();
        $breadcrumbs  = $currentFolder ? $currentFolder->breadcrumbs() : [];

        return view('resources.index', compact(
            'folders', 'documents', 'currentFolder', 'breadcrumbs',
            'stats', 'subjects', 'search', 'type', 'folderId'
        ));
    }

    /* ─────────────────────────────────────────
     |  FOLDERS
     * ───────────────────────────────────────── */
    public function storeFolder(StoreFolderRequest $request)
    {
        Folder::create(array_merge($request->validated(), [
            'created_by' => auth()->id(),
            'is_public'  => $request->boolean('is_public', true),
        ]));

        return back()->with('success', 'ថតត្រូវបានបង្កើតដោយជោគជ័យ!');
    }

    public function updateFolder(StoreFolderRequest $request, Folder $folder)
    {
        $folder->update($request->validated());
        return back()->with('success', 'ថតត្រូវបានកែប្រែ!');
    }

    public function destroyFolder(Folder $folder)
    {
        // Delete all documents inside
        foreach ($folder->documents as $doc) {
            Storage::disk('public')->delete($doc->file_path);
        }
        $folder->delete(); // cascades to children + documents via DB

        return back()->with('success', 'ថតត្រូវបានលុប!');
    }

    /* ─────────────────────────────────────────
     |  DOCUMENTS — UPLOAD
     * ───────────────────────────────────────── */
    public function storeDocument(StoreDocumentRequest $request)
    {
        $file      = $request->file('file');
        $ext       = strtolower($file->getClientOriginalExtension());
        $safeName  = Str::uuid() . '.' . $ext;
        $path      = $file->storeAs('documents', $safeName, 'public');

        Document::create([
            'folder_id'    => $request->folder_id,
            'title'        => $request->title,
            'description'  => $request->description,
            'file_name'    => $safeName,
            'file_path'    => $path,
            'file_type'    => $ext,
            'file_size'    => $file->getSize(),
            'original_name'=> $file->getClientOriginalName(),
            'uploaded_by'  => auth()->id(),
            'is_public'    => $request->boolean('is_public', true),
        ]);

        return back()->with('success', 'ឯកសារត្រូវបានបង្ហោះដោយជោគជ័យ!');
    }

    /* ── Rename ── */
    public function renameDocument(Request $request, Document $document)
    {
        $request->validate(['title' => 'required|string|max:255']);
        $document->update(['title' => $request->title, 'description' => $request->description]);
        return back()->with('success', 'ឯកសារត្រូវបានប្តូរឈ្មោះ!');
    }

    /* ── Move ── */
    public function moveDocument(Request $request, Document $document)
    {
        $request->validate(['folder_id' => 'nullable|exists:folders,id']);
        $document->update(['folder_id' => $request->folder_id]);
        return back()->with('success', 'ឯកសារត្រូវបានផ្លាស់ប្ដូរ!');
    }

    /* ── Delete ── */
    public function destroyDocument(Document $document)
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();
        return back()->with('success', 'ឯកសារត្រូវបានលុប!');
    }

    /* ── Download ── */
    public function download(Document $document)
    {
        if (!Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'File not found');
        }
        $document->incrementDownloads();
        return Storage::disk('public')->download(
            $document->file_path,
            $document->original_name
        );
    }

    /* ── PDF Preview ── */
    public function preview(Document $document)
    {
        abort_if($document->file_type !== 'pdf', 403, 'Only PDF files can be previewed');
        abort_if(!Storage::disk('public')->exists($document->file_path), 404);

        $document->incrementDownloads();

        return response()->file(
            Storage::disk('public')->path($document->file_path),
            ['Content-Type' => 'application/pdf']
        );
    }

    /* ─────────────────────────────────────────
     |  SEARCH (API endpoint for live search)
     * ───────────────────────────────────────── */
    public function search(Request $request)
    {
        $q = $request->input('q', '');
        $docs = Document::where('title', 'like', "%{$q}%")
            ->with(['folder', 'uploader'])
            ->limit(10)
            ->get()
            ->map(fn($d) => [
                'id'         => $d->id,
                'title'      => $d->title,
                'type'       => $d->type_label,
                'type_icon'  => $d->type_icon,
                'type_color' => $d->type_color,
                'folder'     => $d->folder?->name,
                'size'       => $d->file_size_formatted,
                'url'        => route('resources.download', $d),
            ]);

        return response()->json($docs);
    }
}
