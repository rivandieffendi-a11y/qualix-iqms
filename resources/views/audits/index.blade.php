@extends('layouts.app')
@section('title', 'Internal audits')
@section('topbar_title', 'Internal audits')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">ISO 9001 · CLAUSE 9.2</div>
        <h2 class="text-3xl font-bold text-forest">Internal audits</h2>
        <p class="text-sm text-slate-500 mt-1">Plan, execute, and retain evidence for your audit programme.</p>
    </div>
    @if(auth()->user()->role === 'mm')
        <button type="button" onclick="openModal('newAuditModal')" class="px-5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition">
            + New internal audit
        </button>
    @endif
</div>

{{-- 4 Stat Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-9 h-9 rounded-xl bg-forest-soft text-forest flex items-center justify-center"><i data-lucide="shield-check" class="w-4 h-4"></i></div>
            <span class="text-xs font-semibold text-[#15803D]">ISO 9001</span>
        </div>
        <div class="text-xs text-slate-500">Audits YTD</div>
        <div class="text-3xl font-bold text-forest">{{ $stats['total'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-9 h-9 rounded-xl bg-forest-soft text-forest flex items-center justify-center"><i data-lucide="check-circle-2" class="w-4 h-4"></i></div>
        </div>
        <div class="text-xs text-slate-500">Conformities</div>
        <div class="text-3xl font-bold text-forest">{{ $stats['conformities'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-9 h-9 rounded-xl bg-forest-soft text-forest flex items-center justify-center"><i data-lucide="eye" class="w-4 h-4"></i></div>
            <span class="text-xs font-semibold text-[#B45309]">Observations</span>
        </div>
        <div class="text-xs text-slate-500">Observations</div>
        <div class="text-3xl font-bold text-forest">{{ $stats['observations'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-9 h-9 rounded-xl bg-forest-soft text-forest flex items-center justify-center"><i data-lucide="alert-triangle" class="w-4 h-4"></i></div>
            <span class="text-xs font-semibold text-[#B91C1C]">Actionable</span>
        </div>
        <div class="text-xs text-slate-500">Non-Conformities</div>
        <div class="text-3xl font-bold text-forest">{{ $stats['non_conformities'] }}</div>
    </div>
</div>

{{-- Audit Table --}}
<div class="bg-white rounded-2xl border border-borderline overflow-hidden">
    <div class="px-6 py-4 border-b border-borderline">
        <h3 class="font-bold text-base text-forest">Audit schedule &amp; history</h3>
        <p class="text-xs text-slate-400">ISO 9001 internal audit register</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-borderline text-[11px] font-semibold tracking-wider text-slate-400 uppercase bg-canvas/50">
                    <th class="px-6 py-3.5">Audit Code</th>
                    <th class="px-6 py-3.5">Date</th>
                    <th class="px-6 py-3.5">Audited Area</th>
                    <th class="px-6 py-3.5">ISO Clause</th>
                    <th class="px-6 py-3.5">Auditor</th>
                    <th class="px-6 py-3.5">C / O / NC</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-borderline text-sm">
                @forelse($rows as $a)
                    @php
                        $c = $a->findings->where('type', 'Conformity')->count();
                        $o = $a->findings->where('type', 'Observation')->count();
                        $nc = $a->findings->where('type', 'Non-Conformance')->count();
                        $cls = match($a->status) {
                            'Closed' => 'bg-[#DCFCE7] text-[#15803D]',
                            'Report Ready' => 'bg-[#FEF3C7] text-[#B45309]',
                            default => 'bg-[#DBEAFE] text-[#1D4ED8]',
                        };
                    @endphp
                    <tr class="hover:bg-canvas/40">
                        <td class="px-6 py-4 font-semibold text-forest">{{ $a->code }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $a->audit_date->format('d M Y') }}</td>
                        <td class="px-6 py-4">{{ $a->area }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $a->iso_clause }}</td>
                        <td class="px-6 py-4">{{ $a->auditor->name ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs bg-canvas border border-borderline">{{ $c }} / {{ $o }} / {{ $nc }}</span>
                        </td>
                        <td class="px-6 py-4"><span class="px-3 py-1 rounded-full text-xs font-semibold {{ $cls }}">{{ $a->status }}</span></td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('audits.index', ['open' => $a->id]) }}" class="text-xs font-semibold text-forest hover:underline">Detail &rsaquo;</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-6 py-8 text-center text-slate-400">No audits scheduled.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()->role === 'mm')
<div id="newAuditModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-borderline w-full max-w-md shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-borderline flex justify-between items-center">
            <h3 class="font-bold text-base text-forest">Schedule Internal Audit</h3>
            <button onclick="closeModal('newAuditModal')" class="text-slate-400 hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form method="post" action="{{ route('audits.store') }}" class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Audit Date</label>
                    <input type="date" name="audit_date" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">ISO Clause</label>
                    <input name="iso_clause" required placeholder="8.5.1" class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Audited Area</label>
                <input name="area" required placeholder="Sewing Line / Warehouse" class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Lead Auditor</label>
                <select name="auditor_id" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm bg-white">
                    @foreach($auditors as $aud)
                        <option value="{{ $aud->id }}">{{ $aud->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('newAuditModal')" class="px-4 py-2 rounded-xl border border-borderline text-sm font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover">Schedule</button>
            </div>
        </form>
    </div>
</div>
@endif

@if($openAudit)
<div class="fixed inset-0 bg-black/35 z-50 flex justify-end">
    <div class="bg-white w-full max-w-xl h-full shadow-2xl border-l border-borderline flex flex-col">
        <div class="px-6 py-5 border-b border-borderline flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-forest">{{ $openAudit->code }} — {{ $openAudit->area }}</h3>
                <p class="text-xs text-slate-500">ISO Clause {{ $openAudit->iso_clause }} · Auditor: {{ $openAudit->auditor->name ?? '-' }}</p>
            </div>
            <a href="{{ route('audits.index') }}" class="text-slate-400 hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></a>
        </div>
        <div class="p-6 overflow-y-auto flex-1 space-y-5">
            <div>
                <h4 class="text-xs font-bold tracking-wider uppercase text-slate-400 mb-3">Checklist Findings</h4>
                <div class="space-y-3">
                    @forelse($openAudit->findings as $fnd)
                        @php
                            $fCls = match($fnd->type) {
                                'Conformity' => 'bg-[#DCFCE7] text-[#15803D]',
                                'Observation' => 'bg-[#FEF3C7] text-[#B45309]',
                                default => 'bg-[#FEE2E2] text-[#B91C1C]',
                            };
                        @endphp
                        <div class="p-4 rounded-xl border border-borderline bg-canvas/40">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $fCls }}">{{ $fnd->type }}</span>
                                <span class="text-xs text-slate-400">Clause {{ $fnd->clause }}</span>
                            </div>
                            <p class="text-sm text-forest mb-2">{{ $fnd->description }}</p>
                            @if($fnd->ncr)
                                <a href="{{ route('ncr.index', ['open' => $fnd->ncr->id]) }}" class="text-xs font-semibold text-[#B91C1C] hover:underline">Linked NCR: {{ $fnd->ncr->code }} &rsaquo;</a>
                            @elseif($fnd->type === 'Non-Conformance' && auth()->user()->role === 'mm')
                                <form method="post" action="{{ route('audits.findings.convert', $fnd) }}" class="mt-2 pt-2 border-t border-borderline flex flex-wrap gap-2 items-center">
                                    @csrf
                                    <select name="product_id" class="text-xs border border-borderline rounded-lg px-2 py-1 bg-white">
                                        @foreach($products as $p)
                                            <option value="{{ $p->id }}">{{ $p->sku }}</option>
                                        @endforeach
                                    </select>
                                    <input type="number" name="qty" value="1" min="1" class="w-16 text-xs border border-borderline rounded-lg px-2 py-1">
                                    <select name="disposition" class="text-xs border border-borderline rounded-lg px-2 py-1 bg-white">
                                        <option value="Rework">Rework</option>
                                        <option value="Scrap">Scrap</option>
                                    </select>
                                    <button class="px-3 py-1 rounded-lg bg-forest text-white text-xs font-semibold">Convert to NCR</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <div class="text-xs text-slate-400">No findings recorded yet.</div>
                    @endforelse
                </div>
            </div>

            @if(auth()->user()->role === 'mm')
            <form method="post" action="{{ route('audits.findings.store', $openAudit) }}" class="p-4 rounded-2xl border border-borderline space-y-3">
                @csrf
                <h4 class="text-sm font-bold text-forest">Record New Finding</h4>
                <div class="grid grid-cols-2 gap-3">
                    <select name="type" required class="px-3 py-2 rounded-xl border border-borderline text-sm bg-white">
                        <option value="Conformity">Conformity</option>
                        <option value="Observation">Observation</option>
                        <option value="Non-Conformance">Non-Conformance</option>
                    </select>
                    <input name="clause" value="{{ $openAudit->iso_clause }}" required placeholder="Clause" class="px-3 py-2 rounded-xl border border-borderline text-sm">
                </div>
                <textarea name="description" rows="2" required placeholder="Finding description..." class="w-full px-3 py-2 rounded-xl border border-borderline text-sm"></textarea>
                <button type="submit" class="px-4 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover">Add Finding</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endif
@endsection
