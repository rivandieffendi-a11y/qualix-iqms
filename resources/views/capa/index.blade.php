@extends('layouts.app')
@section('title', 'CAPA')
@section('topbar_title', 'CAPA')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">ROOT CAUSE CONTROL</div>
        <h2 class="text-3xl font-bold text-forest">Corrective &amp; Preventive Action</h2>
        <p class="text-sm text-slate-500 mt-1">Build, assign, and verify structured root-cause actions.</p>
    </div>
    @if(auth()->user()->role === 'mm' && $selectableNcrs->isNotEmpty())
        <button type="button" onclick="openModal('newCapaDrawer')" class="px-5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition">
            + New CAPA
        </button>
    @endif
</div>

@if($awaitingNcrs->isNotEmpty())
    <div class="mb-6 px-5 py-4 rounded-2xl bg-[#FEF3C7] border border-amber-200 text-[#B45309] flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <i data-lucide="alert-triangle" class="w-5 h-5 shrink-0"></i>
            <div>
                <div class="text-sm font-bold">{{ $awaitingNcrs->count() }} Major NCR is awaiting CAPA creation</div>
                <div class="text-xs">{{ $awaitingNcrs->pluck('code')->implode(', ') }} must have a corrective action plan before disposition.</div>
            </div>
        </div>
        @if(auth()->user()->role === 'mm')
            <button type="button" onclick="openModal('newCapaDrawer')" class="px-4 py-2 rounded-xl bg-white border border-amber-200 text-xs font-bold text-[#B45309] hover:bg-amber-50">
                Create CAPA
            </button>
        @endif
    </div>
@endif

{{-- CAPA Tracker Table --}}
<div class="bg-white rounded-2xl border border-borderline overflow-hidden">
    <div class="px-6 py-4 border-b border-borderline">
        <h3 class="font-bold text-base text-forest">CAPA tracker</h3>
        <p class="text-xs text-slate-400">Effectiveness checks are required before closure</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-borderline text-[11px] font-semibold tracking-wider text-slate-400 uppercase bg-canvas/50">
                    <th class="px-6 py-3.5">CAPA Code</th>
                    <th class="px-6 py-3.5">Linked NCR</th>
                    <th class="px-6 py-3.5">Person in Charge</th>
                    <th class="px-6 py-3.5">Due Date</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-borderline text-sm">
                @forelse($rows as $c)
                    <tr class="hover:bg-canvas/40">
                        <td class="px-6 py-4 font-semibold text-forest">{{ $c->code }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $c->ncr->code ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $c->pic->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $c->due_date->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                @php
                                    $cls = match($c->status) {
                                        'Closed' => 'bg-[#DCFCE7] text-[#15803D]',
                                        'In Progress' => 'bg-[#DBEAFE] text-[#1D4ED8]',
                                        default => 'bg-[#FEE2E2] text-[#B91C1C]',
                                    };
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $cls }}">{{ $c->status }}</span>
                                @if($c->is_overdue)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FEE2E2] text-[#B91C1C]">Overdue (Terlambat)</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('capa.index', ['open' => $c->id]) }}" class="text-xs font-semibold text-forest hover:underline">Open builder &rsaquo;</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">No CAPAs created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 5-Why CAPA Builder Drawer (Create New) --}}
@if(auth()->user()->role === 'mm' && $selectableNcrs->isNotEmpty())
<div id="newCapaDrawer" class="{{ request('create_for') ? '' : 'hidden' }} fixed inset-0 bg-black/35 z-50 flex justify-end">
    <div class="bg-white w-full max-w-xl h-full shadow-2xl border-l border-borderline flex flex-col">
        <div class="px-6 py-5 border-b border-borderline flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-forest">5-Why CAPA Builder</h3>
                <p class="text-xs text-slate-500">Root cause analysis, corrective &amp; preventive plan</p>
            </div>
            <button onclick="closeModal('newCapaDrawer')" class="text-slate-400 hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form method="post" action="{{ route('capa.store') }}" class="p-6 overflow-y-auto flex-1 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Linked NCR</label>
                <select name="ncr_id" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm bg-white">
                    @foreach($selectableNcrs as $sn)
                        <option value="{{ $sn->id }}" {{ request('create_for') == $sn->id ? 'selected' : '' }}>
                            {{ $sn->code }} ({{ $sn->severity }} — {{ $sn->defect_type }})
                        </option>
                    @endforeach
                </select>
            </div>

            @for($i = 1; $i <= 5; $i++)
                <div>
                    <label class="block text-[11px] font-bold tracking-wider uppercase text-slate-400 mb-1">WHY {{ $i }}</label>
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-9 rounded-lg bg-forest-soft text-forest font-bold text-xs flex items-center justify-center shrink-0">{{ $i }}</span>
                        <input name="why[]" required placeholder="Why did this occur?" class="flex-1 px-3 py-2 rounded-xl border border-borderline text-sm">
                    </div>
                </div>
            @endfor

            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Corrective action</label>
                <textarea name="corrective" rows="2" required class="w-full px-3 py-2 rounded-xl border border-borderline text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Preventive action</label>
                <textarea name="preventive" rows="2" required class="w-full px-3 py-2 rounded-xl border border-borderline text-sm"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Person in charge</label>
                    <select name="pic_id" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm bg-white">
                        @foreach($pics as $pic)
                            <option value="{{ $pic->id }}">{{ $pic->name }} ({{ $pic->role_label }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Due date</label>
                    <input type="date" name="due_date" value="{{ now()->addDays(7)->format('Y-m-d') }}" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
                </div>
            </div>
            <div class="pt-2 flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover">Save CAPA &rsaquo;</button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- Slide-over View / Execute CAPA Drawer --}}
@if($openCapa)
<div class="fixed inset-0 bg-black/35 z-50 flex justify-end">
    <div class="bg-white w-full max-w-xl h-full shadow-2xl border-l border-borderline flex flex-col">
        <div class="px-6 py-5 border-b border-borderline flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-forest">5-Why CAPA Builder</h3>
                <p class="text-xs text-slate-500">{{ $openCapa->code }} · linked to {{ $openCapa->ncr->code ?? '-' }}</p>
            </div>
            <a href="{{ route('capa.index') }}" class="text-slate-400 hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></a>
        </div>
        <div class="p-6 overflow-y-auto flex-1 space-y-4">
            @foreach($openCapa->why as $idx => $w)
                <div>
                    <div class="text-[11px] font-bold tracking-wider uppercase text-slate-400 mb-1">WHY {{ $idx + 1 }}</div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-9 rounded-lg bg-forest-soft text-forest font-bold text-xs flex items-center justify-center shrink-0">{{ $idx + 1 }}</span>
                        <div class="flex-1 px-3 py-2 rounded-xl border border-borderline text-sm bg-canvas/40">{{ $w }}</div>
                    </div>
                </div>
            @endforeach

            <div>
                <div class="text-xs font-semibold text-forest mb-1">Corrective action</div>
                <div class="p-3 rounded-xl border border-borderline text-sm bg-canvas/40">{{ $openCapa->corrective }}</div>
            </div>
            <div>
                <div class="text-xs font-semibold text-forest mb-1">Preventive action</div>
                <div class="p-3 rounded-xl border border-borderline text-sm bg-canvas/40">{{ $openCapa->preventive }}</div>
            </div>
            <div class="grid grid-cols-2 gap-3 text-sm">
                <div class="p-3 rounded-xl border border-borderline"><span class="text-xs text-slate-400 block">Person in charge</span><strong>{{ $openCapa->pic->name ?? '-' }}</strong></div>
                <div class="p-3 rounded-xl border border-borderline"><span class="text-xs text-slate-400 block">Due date</span><strong>{{ $openCapa->due_date->format('d M Y') }}</strong></div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                @if(auth()->user()->role === 'sv' && $openCapa->status === 'Open')
                    <form method="post" action="{{ route('capa.progress', $openCapa) }}">@csrf
                        <button class="px-5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover">Start Progress &rsaquo;</button>
                    </form>
                @endif
                @if(auth()->user()->role === 'mm' && $openCapa->status === 'In Progress')
                    <form method="post" action="{{ route('capa.verify', $openCapa) }}">@csrf
                        <button class="px-5 py-2.5 rounded-xl bg-[#15803D] text-white text-sm font-semibold">Verify &amp; Close &rsaquo;</button>
                    </form>
                @endif
            </div>

            {{-- Timeline --}}
            <div class="pt-3 border-t border-borderline">
                <h4 class="text-xs font-bold tracking-wider uppercase text-slate-400 mb-3">CAPA Audit Trail</h4>
                <div class="space-y-2 border-l-2 border-borderline pl-4">
                    @forelse($timeline as $t)
                        <div>
                            <div class="text-xs font-semibold text-forest">{{ $t->action }}</div>
                            <div class="text-[11px] text-slate-400">{{ $t->user->name ?? 'System' }} · {{ $t->changed_at?->format('d M Y H:i') }}</div>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400">No status changes logged yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
