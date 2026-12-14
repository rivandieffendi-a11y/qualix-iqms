@extends('layouts.app')
@section('title', 'Non-conformances')
@section('topbar_title', 'Non-conformances')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">DEFECT &amp; DISPOSITION CONTROL</div>
        <h2 class="text-3xl font-bold text-forest">Non-conformances (NCR)</h2>
        <p class="text-sm text-slate-500 mt-1">Register garment defects, upload photo evidence, and track production disposition.</p>
    </div>
    @if(auth()->user()->role === 'qc')
        <button type="button" onclick="openModal('createNcrModal')" class="px-5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition">
            + Create NCR
        </button>
    @endif
</div>

{{-- Filters --}}
<form method="get" class="bg-white rounded-2xl border border-borderline p-4 mb-5 flex flex-wrap gap-3 items-center">
    <input name="q" value="{{ $f['q'] ?? '' }}" placeholder="Search NCR code, lot, defect..." class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-borderline text-sm">
    <select name="severity" class="px-3.5 py-2 rounded-xl border border-borderline text-sm bg-white">
        <option value="">All severities</option>
        <option value="Major" {{ ($f['severity'] ?? '') === 'Major' ? 'selected' : '' }}>Major</option>
        <option value="Minor" {{ ($f['severity'] ?? '') === 'Minor' ? 'selected' : '' }}>Minor</option>
    </select>
    <select name="status" class="px-3.5 py-2 rounded-xl border border-borderline text-sm bg-white">
        <option value="">All statuses</option>
        <option value="Open" {{ ($f['status'] ?? '') === 'Open' ? 'selected' : '' }}>Open</option>
        <option value="In Progress" {{ ($f['status'] ?? '') === 'In Progress' ? 'selected' : '' }}>In Progress</option>
        <option value="Closed" {{ ($f['status'] ?? '') === 'Closed' ? 'selected' : '' }}>Closed</option>
    </select>
    <button class="px-4 py-2 rounded-xl border border-borderline text-sm font-semibold text-forest hover:bg-canvas">Filter</button>
</form>

{{-- NCR Table --}}
<div class="bg-white rounded-2xl border border-borderline overflow-hidden">
    <div class="px-6 py-4 border-b border-borderline">
        <h3 class="font-bold text-base text-forest">NCR register</h3>
        <p class="text-xs text-slate-400">{{ $rows->count() }} non-conformance reports</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-borderline text-[11px] font-semibold tracking-wider text-slate-400 uppercase bg-canvas/50">
                    <th class="px-6 py-3.5">NCR Code</th>
                    <th class="px-6 py-3.5">Product</th>
                    <th class="px-6 py-3.5">Defect Type</th>
                    <th class="px-6 py-3.5">Qty</th>
                    <th class="px-6 py-3.5">Severity</th>
                    <th class="px-6 py-3.5">Disposition</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-borderline text-sm">
                @forelse($rows as $n)
                    <tr class="hover:bg-canvas/40">
                        <td class="px-6 py-4 font-semibold text-forest">{{ $n->code }}</td>
                        <td class="px-6 py-4">{{ $n->product->sku ?? '' }} — {{ $n->product->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $n->defect_type }}</td>
                        <td class="px-6 py-4 font-medium">{{ $n->qty }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $n->severity === 'Major' ? 'bg-[#FEE2E2] text-[#B91C1C]' : 'bg-[#FEF3C7] text-[#B45309]' }}">
                                {{ $n->severity }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-600">{{ $n->disposition }}</td>
                        <td class="px-6 py-4">
                            @php
                                $stCls = match($n->status) {
                                    'Closed' => 'bg-[#DCFCE7] text-[#15803D]',
                                    'In Progress' => 'bg-[#DBEAFE] text-[#1D4ED8]',
                                    default => 'bg-[#FEE2E2] text-[#B91C1C]',
                                };
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $stCls }}">{{ $n->status }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('ncr.index', ['open' => $n->id]) }}" class="text-xs font-semibold text-forest hover:underline">Detail &rsaquo;</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-6 py-8 text-center text-slate-400">No NCRs found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Create NCR Modal (pre-filled if ?from=inspection_id) --}}
@if(auth()->user()->role === 'qc')
<div id="createNcrModal" class="{{ $from ? '' : 'hidden' }} fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-borderline w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-borderline flex justify-between items-center">
            <div>
                <h3 class="font-bold text-base text-forest">Create Non-Conformance Report</h3>
                <p class="text-xs text-slate-500">Log garment defect details and disposition.</p>
            </div>
            <button onclick="closeModal('createNcrModal')" class="text-slate-400 hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form method="post" action="{{ route('ncr.store') }}" enctype="multipart/form-data" class="p-6 space-y-3.5 max-h-[80vh] overflow-y-auto">
            @csrf
            @if($from)
                <input type="hidden" name="inspection_id" value="{{ $from->id }}">
                <div class="px-3.5 py-2.5 rounded-xl bg-[#FEE2E2] text-[#B91C1C] text-xs font-medium">
                    Triggered from failed inspection <strong>{{ $from->code }}</strong> (Lot {{ $from->lot }})
                </div>
            @endif
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Garment Product</label>
                    @if($products->isEmpty())
                        <div class="px-3 py-2 rounded-xl bg-[#FEF3C7] text-[#B45309] text-[11px]">
                            No products yet. Ask SME Owner to add products in Settings.
                        </div>
                    @else
                        <select name="product_id" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm bg-white">
                            @foreach($products as $p)
                                <option value="{{ $p->id }}" {{ ($from && $from->product_id === $p->id) ? 'selected' : '' }}>{{ $p->sku }} — {{ $p->name }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Lot Code</label>
                    <input name="lot" value="{{ old('lot', $from->lot ?? '') }}" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Defect Type</label>
                    <select name="defect_type" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm bg-white">
                        @foreach($defectTypes as $dt)
                            <option value="{{ $dt->name }}">{{ $dt->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Defect Qty</label>
                    <input type="number" name="qty" min="1" value="{{ old('qty', $from->defect_qty ?? 1) }}" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Severity</label>
                    <select name="severity" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm bg-white">
                        <option value="Major">Major</option>
                        <option value="Minor">Minor</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Disposition</label>
                    <select name="disposition" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm bg-white">
                        <option value="Rework">Rework</option>
                        <option value="Scrap">Scrap</option>
                        <option value="Conditional Acceptance">Conditional Acceptance</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Description</label>
                <textarea name="description" rows="2" class="w-full px-3 py-2 rounded-xl border border-borderline text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Photo Evidence</label>
                <input type="file" name="photo" accept="image/*" class="w-full text-xs">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('createNcrModal')" class="px-4 py-2 rounded-xl border border-borderline text-sm font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover">Save NCR</button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- Slide-over Detail Drawer --}}
@if($openNcr)
<div class="fixed inset-0 bg-black/35 z-50 flex justify-end">
    <div class="bg-white w-full max-w-xl h-full shadow-2xl border-l border-borderline flex flex-col">
        <div class="px-6 py-5 border-b border-borderline flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-forest">{{ $openNcr->code }}</h3>
                <p class="text-xs text-slate-500">{{ $openNcr->product->sku ?? '' }} · {{ $openNcr->product->name ?? '-' }} · Lot {{ $openNcr->lot }}</p>
            </div>
            <a href="{{ route('ncr.index') }}" class="text-slate-400 hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></a>
        </div>
        <div class="p-6 overflow-y-auto flex-1 space-y-5">
            <div class="grid grid-cols-2 gap-3 text-sm bg-canvas p-4 rounded-2xl border border-borderline">
                <div><span class="text-xs text-slate-400 block">Defect Type</span><strong>{{ $openNcr->defect_type }}</strong></div>
                <div><span class="text-xs text-slate-400 block">Quantity</span><strong>{{ $openNcr->qty }} pcs</strong></div>
                <div><span class="text-xs text-slate-400 block">Severity</span><strong>{{ $openNcr->severity }}</strong></div>
                <div><span class="text-xs text-slate-400 block">Disposition</span><strong>{{ $openNcr->disposition }}</strong></div>
                <div class="col-span-2"><span class="text-xs text-slate-400 block">Description</span>{{ $openNcr->description ?: '-' }}</div>
            </div>

            @if($openNcr->photo_path)
                <div>
                    <div class="text-xs font-semibold text-forest mb-1.5">Photo Evidence</div>
                    <img src="{{ asset('storage/' . $openNcr->photo_path) }}" class="rounded-xl border border-borderline max-h-48 object-cover">
                </div>
            @endif

            {{-- Actions --}}
            <div class="flex flex-wrap gap-2">
                @if(auth()->user()->role === 'sv' && $openNcr->status === 'Open')
                    <form method="post" action="{{ route('ncr.start', $openNcr) }}">@csrf
                        <button class="px-4 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover">Start Handling &rsaquo;</button>
                    </form>
                @endif
                @if(auth()->user()->role === 'mm' && $openNcr->status !== 'Closed' && !$openNcr->capa && $openNcr->severity !== 'Mayor' && $openNcr->severity !== 'Major')
                    <form method="post" action="{{ route('ncr.close', $openNcr) }}">@csrf
                        <button class="px-4 py-2 rounded-xl bg-[#15803D] text-white text-xs font-semibold">Close NCR</button>
                    </form>
                @endif
                @if(auth()->user()->role === 'mm' && !$openNcr->capa && $openNcr->status !== 'Closed')
                    <a href="{{ route('capa.index', ['create_for' => $openNcr->id]) }}" class="px-4 py-2 rounded-xl bg-forest text-white text-xs font-semibold">Build 5-Why CAPA &rsaquo;</a>
                @endif
            </div>

            {{-- Activity Timeline --}}
            <div>
                <h4 class="text-xs font-bold tracking-wider uppercase text-slate-400 mb-3">Status Transition Timeline</h4>
                <div class="space-y-3 border-l-2 border-borderline pl-4">
                    @forelse($timeline as $t)
                        <div>
                            <div class="text-xs font-semibold text-forest">{{ $t->action }}</div>
                            <div class="text-[11px] text-slate-400">
                                {{ $t->user->name ?? 'System' }} · {{ $t->changed_at?->format('d M Y H:i') }}
                                @if($t->old_status || $t->new_status)
                                    ({{ $t->old_status ?? 'New' }} &rarr; {{ $t->new_status }})
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400">No transitions logged.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
