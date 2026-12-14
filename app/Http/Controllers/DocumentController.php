<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, Document};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $r)
    {
        $q = Document::with(['uploader', 'approver'])->latest('id');
        if (auth()->user()->role !== 'mm') {
            $q->where('status', 'Active');
        }
        if ($r->type) {
            $q->where('type', $r->type);
        }
        if ($r->status && auth()->user()->role === 'mm') {
            $q->where('status', $r->status);
        }
        if ($t = $r->q) {
            $q->where(fn($w) => $w->where('code', 'like', "%$t%")->orWhere('title', 'like', "%$t%"));
        }

        return view('documents.index', [
            'rows' => $q->get(),
            'activeCount' => Document::where('status', 'Active')->count(),
            'pendingCount' => Document::where('status', 'Pending Approval')->count(),
            'f' => $r->only('q', 'type', 'status'),
        ]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'code' => 'required|string|max:30',
            'title' => 'required|string|max:180',
            'type' => 'required|in:SOP,Work Instruction,Form',
            'file' => 'required|file|mimes:pdf,docx,doc|max:10240',
        ]);

        $code = strtoupper(trim($d['code']));
        $rev = Document::withTrashed()->where('code', $code)->count() + 1;
        $path = $r->file('file')->store('documents', 'public');

        $doc = Document::create([
            'code' => $code,
            'title' => $d['title'],
            'type' => $d['type'],
            'revision' => $rev,
            'status' => 'Pending Approval',
            'file_path' => $path,
            'uploaded_by' => auth()->id(),
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'model_type' => 'Document',
            'model_id' => $doc->id,
            'new_status' => 'Pending Approval',
            'action' => 'Uploaded ' . $doc->code . ' Rev ' . $doc->revision,
            'changed_at' => now(),
        ]);

        return back()->with('ok', $doc->code . ' Rev ' . $doc->revision . ' uploaded and pending approval.');
    }

    public function approve(Document $document)
    {
        Document::where('code', $document->code)->where('status', 'Active')->update(['status' => 'Archived']);

        $document->update([
            'status' => 'Active',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'model_type' => 'Document',
            'model_id' => $document->id,
            'old_status' => 'Pending Approval',
            'new_status' => 'Active',
            'action' => 'Approved ' . $document->code . ' Rev ' . $document->revision . ' (previous active archived)',
            'changed_at' => now(),
        ]);

        return back()->with('ok', $document->code . ' Rev ' . $document->revision . ' is now Active.');
    }

    public function download(Document $document)
    {
        if (Storage::disk('public')->exists($document->file_path)) {
            return Storage::disk('public')->download($document->file_path, $document->code . '-Rev' . $document->revision . '.pdf');
        }

        // Fallback generated text file for seeded demo documents
        return response("Qualix Controlled Document\nCode: {$document->code}\nTitle: {$document->title}\nRevision: Rev {$document->revision}\nStatus: {$document->status}\n", 200, [
            'Content-Type' => 'text/plain',
            'Content-Disposition' => 'attachment; filename="' . $document->code . '-Rev' . $document->revision . '.txt"',
        ]);
    }
}
