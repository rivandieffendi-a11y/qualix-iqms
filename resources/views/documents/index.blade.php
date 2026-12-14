@extends('layouts.app')
@section('title', 'Documents')
@section('topbar_title', 'Documents')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">CONTROLLED INFORMATION</div>
        <h2 class="text-3xl font-bold text-forest">Documents</h2>
        <p class="text-sm text-slate-500 mt-1">Manage revision-controlled SOPs, work instructions, and forms.</p>
    </div>
    @if(auth()->user()->role === 'mm')
        <button type="button" onclick="openModal('uploadDocModal')" class="px-5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition flex items-center gap-2">
            <i data-lucide="upload" class="w-4 h-4"></i> Upload document
        </button>
    @endif
</div>

{{-- Filters --}}
<form method="get" class="bg-white rounded-2xl border border-borderline p-4 mb-5 flex flex-wrap gap-3 items-center">
    <input name="q" value="{{ $f['q'] ?? '' }}" placeholder="Search code or title..." class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-borderline text-sm">
    <select name="type" class="px-3.5 py-2 rounded-xl border border-borderline text-sm bg-white">
        <option value="">All document types</option>
        <option value="SOP" {{ ($f['type'] ?? '') === 'SOP' ? 'selected' : '' }}>SOP</option>
        <option value="Work Instruction" {{ ($f['type'] ?? '') === 'Work Instruction' ? 'selected' : '' }}>Work Instruction</option>
        <option value="Form" {{ ($f['type'] ?? '') === 'Form' ? 'selected' : '' }}>Form</option>
    </select>
    @if(auth()->user()->role === 'mm')
    <select name="status" class="px-3.5 py-2 rounded-xl border border-borderline text-sm bg-white">
        <option value="">All statuses</option>
        <option value="Pending Approval" {{ ($f['status'] ?? '') === 'Pending Approval' ? 'selected' : '' }}>Pending Approval</option>
        <option value="Active" {{ ($f['status'] ?? '') === 'Active' ? 'selected' : '' }}>Active</option>
        <option value="Archived" {{ ($f['status'] ?? '') === 'Archived' ? 'selected' : '' }}>Archived</option>
    </select>
    @endif
    <button class="px-4 py-2 rounded-xl border border-borderline text-sm font-semibold text-forest hover:bg-canvas">Filter</button>
</form>

{{-- Repository Table --}}
<div class="bg-white rounded-2xl border border-borderline overflow-hidden">
    <div class="px-6 py-4 border-b border-borderline">
        <h3 class="font-bold text-base text-forest">Controlled document repository</h3>
        <p class="text-xs text-slate-400">{{ $activeCount }} active documents · {{ $pendingCount }} pending approval</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-borderline text-[11px] font-semibold tracking-wider text-slate-400 uppercase bg-canvas/50">
                    <th class="px-6 py-3.5">Doc Code</th>
                    <th class="px-6 py-3.5">Title</th>
                    <th class="px-6 py-3.5">Type</th>
                    <th class="px-6 py-3.5">Revision</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5 text-right">Controlled Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-borderline text-sm">
                @forelse($rows as $doc)
                    <tr class="hover:bg-canvas/40">
                        <td class="px-6 py-4 font-semibold text-forest">{{ $doc->code }}</td>
                        <td class="px-6 py-4">{{ $doc->title }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $doc->type }}</td>
                        <td class="px-6 py-4"><span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#DBEAFE] text-[#1D4ED8]">Rev {{ $doc->revision }}</span></td>
                        <td class="px-6 py-4">
                            @php
                                $cls = match($doc->status) {
                                    'Active' => 'bg-[#DCFCE7] text-[#15803D]',
                                    'Pending Approval' => 'bg-[#FEF3C7] text-[#B45309]',
                                    default => 'bg-slate-100 text-slate-600',
                                };
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $cls }}">{{ $doc->status }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('documents.download', $doc) }}" class="px-3 py-1.5 rounded-xl border border-borderline text-xs font-semibold text-forest hover:bg-canvas flex items-center gap-1.5">
                                    <i data-lucide="download" class="w-3.5 h-3.5"></i> Download
                                </a>
                                @if(auth()->user()->role === 'mm' && $doc->status === 'Pending Approval')
                                    <form method="post" action="{{ route('documents.approve', $doc) }}">@csrf
                                        <button class="px-3.5 py-1.5 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover flex items-center gap-1.5">
                                            <i data-lucide="check" class="w-3.5 h-3.5"></i> Approve
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">No documents found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()->role === 'mm')
<div id="uploadDocModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-borderline w-full max-w-md shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-borderline flex justify-between items-center">
            <div>
                <h3 class="font-bold text-base text-forest">Upload Controlled Document</h3>
                <p class="text-xs text-slate-500">Existing document codes automatically increment revision.</p>
            </div>
            <button onclick="closeModal('uploadDocModal')" class="text-slate-400 hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form method="post" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Document Code</label>
                <input name="code" required placeholder="SOP-QC-002" class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Title</label>
                <input name="title" required placeholder="In-Process Inspection Procedure" class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Type</label>
                <select name="type" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm bg-white">
                    <option value="SOP">SOP</option>
                    <option value="Work Instruction">Work Instruction</option>
                    <option value="Form">Form</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">File (PDF / DOCX)</label>
                <input type="file" name="file" accept=".pdf,.doc,.docx" required class="w-full text-xs">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('uploadDocModal')" class="px-4 py-2 rounded-xl border border-borderline text-sm font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover">Upload</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
