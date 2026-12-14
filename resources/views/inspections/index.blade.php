@extends('layouts.app')
@section('title', 'Inspections')
@section('topbar_title', 'Inspections')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">QUALITY CHECKLISTS</div>
        <h2 class="text-3xl font-bold text-forest">Inspections</h2>
        <p class="text-sm text-slate-500 mt-1">
            Acceptance thresholds: Incoming {{ $limits['incoming'] }}% · In-Process {{ $limits['in-process'] }}% · Final {{ $limits['final'] }}%
        </p>
    </div>
    @if(auth()->user()->role === 'qc')
        <button type="button" onclick="openModal('newInspectionModal')" class="px-5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition">
            + New Inspection
        </button>
    @endif
</div>

{{-- Filters --}}
<form method="get" class="bg-white rounded-2xl border border-borderline p-4 mb-5 flex flex-wrap gap-3 items-center">
    <select name="stage" class="px-3.5 py-2 rounded-xl border border-borderline text-sm bg-white">
        <option value="">All stages</option>
        <option value="incoming" {{ ($f['stage'] ?? '') === 'incoming' ? 'selected' : '' }}>Incoming (Fabric/Accessories)</option>
        <option value="in-process" {{ ($f['stage'] ?? '') === 'in-process' ? 'selected' : '' }}>In-Process (Cutting/Sewing)</option>
        <option value="final" {{ ($f['stage'] ?? '') === 'final' ? 'selected' : '' }}>Final (Finishing/Packing)</option>
    </select>
    <select name="status" class="px-3.5 py-2 rounded-xl border border-borderline text-sm bg-white">
        <option value="">All results</option>
        <option value="pass" {{ ($f['status'] ?? '') === 'pass' ? 'selected' : '' }}>Pass</option>
        <option value="fail" {{ ($f['status'] ?? '') === 'fail' ? 'selected' : '' }}>Failed</option>
    </select>
    <button class="px-4 py-2 rounded-xl border border-borderline text-sm font-semibold text-forest hover:bg-canvas">Apply</button>
</form>

{{-- Table --}}
<div class="bg-white rounded-2xl border border-borderline overflow-hidden">
    <div class="px-6 py-4 border-b border-borderline">
        <h3 class="font-bold text-base text-forest">Inspection log</h3>
        <p class="text-xs text-slate-400">{{ $rows->count() }} recorded inspections</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-borderline text-[11px] font-semibold tracking-wider text-slate-400 uppercase bg-canvas/50">
                    <th class="px-6 py-3.5">Code</th>
                    <th class="px-6 py-3.5">Date</th>
                    <th class="px-6 py-3.5">Stage</th>
                    <th class="px-6 py-3.5">Product</th>
                    <th class="px-6 py-3.5">Lot</th>
                    <th class="px-6 py-3.5">Sample / Defect</th>
                    <th class="px-6 py-3.5">Result</th>
                    <th class="px-6 py-3.5">Inspector</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-borderline text-sm">
                @forelse($rows as $i)
                    @php $rate = $i->sample_qty ? round($i->defect_qty / $i->sample_qty * 100, 2) : 0; @endphp
                    <tr class="hover:bg-canvas/40">
                        <td class="px-6 py-4 font-semibold text-forest">{{ $i->code }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $i->inspected_at->format('d M Y') }}</td>
                        <td class="px-6 py-4"><span class="px-2.5 py-1 rounded-full text-xs font-medium bg-canvas border border-borderline">{{ ucfirst($i->stage) }}</span></td>
                        <td class="px-6 py-4 font-medium">{{ $i->product->sku ?? '' }} — {{ $i->product->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $i->lot }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $i->sample_qty }} / {{ $i->defect_qty }} ({{ $rate }}%)</td>
                        <td class="px-6 py-4">
                            @if($i->passed)
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#DCFCE7] text-[#15803D]">Pass</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#FEE2E2] text-[#B91C1C]">Failed</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-600">{{ $i->inspector->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-6 py-8 text-center text-slate-400">No inspections recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()->role === 'qc')
<div id="newInspectionModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-borderline w-full max-w-lg shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-borderline flex justify-between items-center">
            <div>
                <h3 class="font-bold text-base text-forest">Record Quality Inspection</h3>
                <p class="text-xs text-slate-500">System automatically evaluates Pass/Failed against stage threshold.</p>
            </div>
            <button onclick="closeModal('newInspectionModal')" class="text-slate-400 hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form method="post" action="{{ route('inspections.store') }}" class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Stage</label>
                    <select name="stage" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm bg-white">
                        <option value="incoming">Incoming ({{ $limits['incoming'] }}%)</option>
                        <option value="in-process">In-Process ({{ $limits['in-process'] }}%)</option>
                        <option value="final">Final ({{ $limits['final'] }}%)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Date</label>
                    <input type="date" name="inspected_at" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Garment Product</label>
                @if($products->isEmpty())
                    <div class="px-3 py-2.5 rounded-xl bg-[#FEF3C7] text-[#B45309] text-xs">
                        No products in catalog yet. Please ask your SME Owner to add products in <strong>Settings &rarr; Product cost catalog</strong>.
                    </div>
                @else
                    <select name="product_id" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm bg-white">
                        @foreach($products as $p)
                            <option value="{{ $p->id }}">{{ $p->sku }} — {{ $p->name }}</option>
                        @endforeach
                    </select>
                @endif
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Lot Code</label>
                    <input name="lot" required placeholder="LOT-0520-A" class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Sample Size</label>
                    <input type="number" name="sample_qty" min="1" value="100" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Defect Count</label>
                    <input type="number" name="defect_qty" min="0" value="0" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Notes (optional)</label>
                <textarea name="notes" rows="2" class="w-full px-3 py-2 rounded-xl border border-borderline text-sm"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('newInspectionModal')" class="px-4 py-2 rounded-xl border border-borderline text-sm font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover">Submit Inspection</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
