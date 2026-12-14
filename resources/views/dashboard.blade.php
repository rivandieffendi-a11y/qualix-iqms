@extends('layouts.app')
@section('title', 'Overview')
@section('topbar_title', 'Overview')
@section('content')
@php
    $u = auth()->user();
    $firstName = explode(' ', trim($u->name))[0];
@endphp

<div class="mb-6 flex items-end justify-between">
    <div>
        <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">LIVE PERFORMANCE</div>
        <h2 class="text-3xl font-bold text-forest">Good morning, {{ $firstName }}.</h2>
        <p class="text-sm text-slate-500 mt-1">Your {{ strtolower($u->role_label) }} workspace is ready.</p>
    </div>
</div>

@if($majorNoCapa > 0 && in_array($u->role, ['mm', 'ow']))
    <div class="mb-5 px-5 py-3.5 rounded-2xl bg-[#FEF3C7] border border-amber-200 text-[#B45309] flex items-center justify-between">
        <div class="flex items-center gap-3 text-sm font-medium">
            <i data-lucide="alert-triangle" class="w-5 h-5 shrink-0"></i>
            <span><strong>{{ $majorNoCapa }} Major NCR</strong> is awaiting CAPA creation.</span>
        </div>
        @if($u->role === 'mm')
            <a href="{{ route('capa.index') }}" class="px-4 py-1.5 rounded-xl bg-white border border-amber-200 text-xs font-bold text-[#B45309] hover:bg-amber-50">Create CAPA</a>
        @endif
    </div>
@endif

@if($overdueCapas > 0 && in_array($u->role, ['sv', 'mm', 'ow']))
    <div class="mb-5 px-5 py-3.5 rounded-2xl bg-[#FEE2E2] border border-red-200 text-[#B91C1C] flex items-center justify-between">
        <div class="flex items-center gap-3 text-sm font-medium">
            <i data-lucide="clock" class="w-5 h-5 shrink-0"></i>
            <span><strong>{{ $overdueCapas }} CAPA</strong> past due date — Overdue (Terlambat).</span>
        </div>
        @if(in_array($u->role, ['sv', 'mm']))
            <a href="{{ route('capa.index') }}" class="px-4 py-1.5 rounded-xl bg-white border border-red-200 text-xs font-bold text-[#B91C1C] hover:bg-red-50">Review CAPA</a>
        @endif
    </div>
@endif

{{-- 4 KPI Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl bg-forest-soft text-forest flex items-center justify-center">
                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
            </div>
            <span class="text-xs font-semibold text-[#15803D]">Target 95%</span>
        </div>
        <div class="text-xs text-slate-500 mb-1">First Time Through</div>
        <div class="text-3xl font-bold text-forest">{{ number_format($kpi['ftt'], 1) }}%</div>
    </div>

    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl bg-forest-soft text-forest flex items-center justify-center">
                <i data-lucide="wallet" class="w-4 h-4"></i>
            </div>
            <span class="text-xs font-semibold text-slate-500">Rework &amp; Scrap</span>
        </div>
        <div class="text-xs text-slate-500 mb-1">Cost of Poor Quality</div>
        <div class="text-3xl font-bold text-forest">Rp {{ number_format($kpi['cost'], 0, ',', '.') }}</div>
    </div>

    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl bg-forest-soft text-forest flex items-center justify-center">
                <i data-lucide="alert-triangle" class="w-4 h-4"></i>
            </div>
            <span class="text-xs font-semibold text-[#B91C1C]">{{ $kpi['open_ncrs'] }} active</span>
        </div>
        <div class="text-xs text-slate-500 mb-1">Open NCRs</div>
        <div class="text-3xl font-bold text-forest">{{ $kpi['open_ncrs'] }}</div>
    </div>

    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="flex items-center justify-between mb-4">
            <div class="w-9 h-9 rounded-xl bg-forest-soft text-forest flex items-center justify-center">
                <i data-lucide="target" class="w-4 h-4"></i>
            </div>
            <span class="text-xs font-semibold text-[#15803D]">Defect Rate {{ number_format($kpi['dr'], 2) }}%</span>
        </div>
        <div class="text-xs text-slate-500 mb-1">CAPA closure rate</div>
        <div class="text-3xl font-bold text-forest">{{ number_format($kpi['capa_closure'], 1) }}%</div>
    </div>
</div>

{{-- Chart & Activity --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-borderline p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase">QUALITY TREND</div>
                <h3 class="text-base font-bold text-forest">First Time Through</h3>
                <p class="text-xs text-slate-400">Daily pass rate across garment production lines</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#DCFCE7] text-[#15803D]">Target 95%</span>
        </div>
        <canvas id="overviewFttChart" height="120"></canvas>
    </div>

    <div class="bg-white rounded-2xl border border-borderline p-6">
        <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">AUDIT TRAIL</div>
        <h3 class="text-base font-bold text-forest mb-4">Recent activity</h3>
        <div class="space-y-3">
            @forelse($logs as $log)
                <div class="pb-3 border-b border-borderline last:border-0 last:pb-0">
                    <div class="text-xs font-semibold text-forest">{{ $log->action }}</div>
                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $log->user->name ?? 'System' }} · {{ $log->changed_at?->diffForHumans() ?? $log->created_at->diffForHumans() }}</div>
                </div>
            @empty
                <p class="text-xs text-slate-400">No activity recorded yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const tData = @json($kpi['trend']);
new Chart(document.getElementById('overviewFttChart'), {
    type: 'bar',
    data: {
        labels: tData.map(x => x.d),
        datasets: [{
            label: 'First Time Through (%)',
            data: tData.map(x => x.ftt),
            backgroundColor: '#D6E2DD',
            hoverBackgroundColor: '#0F2922',
            borderRadius: 8,
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { min: 80, max: 100 } }
    }
});
</script>
@endpush
