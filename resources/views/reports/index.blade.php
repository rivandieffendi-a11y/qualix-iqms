@extends('layouts.app')
@section('title', 'Reports')
@section('topbar_title', 'Reports')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">FINANCIAL &amp; QUALITY ANALYTICS</div>
        <h2 class="text-3xl font-bold text-forest">Reports</h2>
        <p class="text-sm text-slate-500 mt-1">Real-time FTT, Defect Rate, Pareto loss concentration, and COPQ export.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2 no-print">
        <form method="get" class="flex items-center gap-2">
            <select name="product" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-borderline text-sm bg-white">
                <option value="">All products</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ $pid == $p->id ? 'selected' : '' }}>{{ $p->sku }} — {{ $p->name }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('reports.export.csv', ['product' => $pid]) }}" class="px-4 py-2 rounded-xl border border-borderline bg-white text-sm font-semibold text-forest hover:bg-canvas flex items-center gap-2">
            <i data-lucide="file-spreadsheet" class="w-4 h-4"></i> Export Excel/CSV
        </a>
        <a href="{{ route('reports.export.pdf', ['product' => $pid]) }}" target="_blank" class="px-4 py-2 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover flex items-center gap-2">
            <i data-lucide="printer" class="w-4 h-4"></i> Export PDF
        </a>
    </div>
</div>

{{-- 4 KPI Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="text-xs text-slate-500 mb-1">First Time Through</div>
        <div class="text-2xl font-bold text-forest">{{ number_format($k['ftt'], 1) }}%</div>
    </div>
    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="text-xs text-slate-500 mb-1">Defect Rate</div>
        <div class="text-2xl font-bold text-terracotta">{{ number_format($k['dr'], 2) }}%</div>
    </div>
    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="text-xs text-slate-500 mb-1">Rework / Scrap Units</div>
        <div class="text-2xl font-bold text-forest">{{ $k['rework'] }} / {{ $k['scrap'] }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="text-xs text-slate-500 mb-1">Estimated COPQ</div>
        <div class="text-2xl font-bold text-[#B91C1C]">Rp {{ number_format($k['cost'], 0, ',', '.') }}</div>
    </div>
</div>

{{-- Interactive Trend Chart --}}
<div class="bg-white rounded-2xl border border-borderline p-6 mb-6">
    <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">INTERACTIVE TREND</div>
    <h3 class="text-lg font-bold text-forest mb-4">Defect rate vs FTT</h3>
    <canvas id="reportTrendChart" height="100"></canvas>
</div>

{{-- Pareto Defects --}}
<div class="bg-white rounded-2xl border border-borderline p-6 mb-6">
    <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">PARETO DEFECTS</div>
    <h3 class="text-lg font-bold text-forest mb-4">Loss concentration</h3>
    @php $maxDefect = $k['pareto']->max() ?: 1; @endphp
    <div class="space-y-3">
        @forelse($k['pareto'] as $type => $qty)
            @php $pct = round($qty / $maxDefect * 100); @endphp
            <div class="flex items-center gap-4">
                <div class="w-48 text-sm text-forest font-medium truncate">{{ $type }}</div>
                <div class="flex-1 h-6 bg-canvas rounded-lg overflow-hidden">
                    <div class="h-full rounded-lg {{ $loop->first ? 'bg-terracotta' : 'bg-[#82A396]' }}" style="width: {{ $pct }}%"></div>
                </div>
                <div class="w-12 text-right text-sm font-bold text-forest">{{ $qty }}</div>
            </div>
        @empty
            <div class="text-sm text-slate-400">No defect records for selected filter.</div>
        @endforelse
    </div>
</div>

{{-- COPQ Breakdown Table --}}
<div class="bg-white rounded-2xl border border-borderline overflow-hidden">
    <div class="px-6 py-4 border-b border-borderline">
        <h3 class="font-bold text-base text-forest">COPQ contributor breakdown (Rework &amp; Scrap only)</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-borderline text-[11px] font-semibold tracking-wider text-slate-400 uppercase bg-canvas/50">
                    <th class="px-6 py-3.5">NCR Code</th>
                    <th class="px-6 py-3.5">Product</th>
                    <th class="px-6 py-3.5">Defect Type</th>
                    <th class="px-6 py-3.5">Disposition</th>
                    <th class="px-6 py-3.5">Qty</th>
                    <th class="px-6 py-3.5 text-right">Estimated COPQ</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-borderline text-sm">
                @forelse($k['copq_ncrs'] as $x)
                    <tr>
                        <td class="px-6 py-4 font-semibold text-forest">{{ $x->code }}</td>
                        <td class="px-6 py-4">{{ $x->product->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $x->defect_type }}</td>
                        <td class="px-6 py-4">{{ $x->disposition }}</td>
                        <td class="px-6 py-4">{{ $x->qty }}</td>
                        <td class="px-6 py-4 text-right font-bold text-[#B91C1C]">Rp {{ number_format($x->qty * ($x->product->unit_price ?? 0), 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">No Rework/Scrap NCRs found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const repTrend = @json($k['trend']);
new Chart(document.getElementById('reportTrendChart'), {
    type: 'line',
    data: {
        labels: repTrend.map(x => x.d),
        datasets: [
            { label: 'FTT (%)', data: repTrend.map(x => x.ftt), borderColor: '#2B5B4E', borderWidth: 3, tension: 0.4 },
            { label: 'Defect rate (%)', data: repTrend.map(x => x.dr), borderColor: '#E06D4B', borderWidth: 3, tension: 0.4 }
        ]
    },
    options: { scales: { y: { beginAtZero: true } } }
});
</script>
@endpush
