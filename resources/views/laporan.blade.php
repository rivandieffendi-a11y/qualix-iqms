@extends('layouts.app')
@section('title', 'Laporan KPI Mutu')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-0">Laporan KPI Mutu & Biaya Mutu Buruk (COPQ)</h4>
        <small class="text-secondary">Analisis performa mutu dan estimasi biaya rework/scrap</small>
    </div>
    <div class="d-flex flex-wrap gap-2 no-print">
        <form method="get" class="d-flex gap-2">
            <select name="product" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Produk</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}" {{ $pid == $p->id ? 'selected' : '' }}>{{ $p->sku }} - {{ $p->name }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('laporan.export', ['product' => $pid]) }}" class="btn btn-sm btn-success">
            <i class="bi bi-file-earmark-spreadsheet"></i> Ekspor CSV / Excel
        </a>
        <button onclick="window.print()" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-printer"></i> Cetak / PDF
        </button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card kc p-3"><div class="small text-secondary">Defect Rate</div><div class="fs-3 fw-bold text-primary">{{ number_format($k['dr'], 2) }}%</div></div></div>
    <div class="col-md-3"><div class="card kc p-3"><div class="small text-secondary">First Time Through</div><div class="fs-3 fw-bold text-success">{{ number_format($k['ftt'], 1) }}%</div></div></div>
    <div class="col-md-3"><div class="card kc p-3"><div class="small text-secondary">Rework / Scrap</div><div class="fs-3 fw-bold text-warning">{{ $k['rework'] }} / {{ $k['scrap'] }}</div></div></div>
    <div class="col-md-3"><div class="card kc p-3"><div class="small text-secondary">Estimasi COPQ</div><div class="fs-3 fw-bold text-danger">Rp {{ number_format($k['cost'], 0, ',', '.') }}</div></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card kc p-3 h-100">
            <h6 class="fw-bold mb-3">Trend Chart (Defect Rate %)</h6>
            <canvas id="trendChart" height="160"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card kc p-3 h-100">
            <h6 class="fw-bold mb-3">Pareto Penyebab Cacat</h6>
            <canvas id="paretoChart" height="160"></canvas>
        </div>
    </div>
</div>

<div class="card kc p-3">
    <h6 class="fw-bold mb-3">Rincian NCR Penyumbang Biaya Mutu (Rework & Scrap)</h6>
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead><tr><th>Kode NCR</th><th>Produk</th><th>Jenis Cacat</th><th>Disposisi</th><th>Qty</th><th>Estimasi Biaya</th></tr></thead>
            <tbody>
                @forelse($k['ncrs'] as $x)
                <tr>
                    <td class="fw-semibold">{{ $x->code }}</td>
                    <td>{{ $x->product->name ?? '-' }}</td>
                    <td>{{ $x->defect_type }}</td>
                    <td>{{ $x->disposition }}</td>
                    <td>{{ $x->qty }}</td>
                    <td>Rp {{ number_format($x->qty * ($x->product->unit_price ?? 0), 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-secondary py-3">Tidak ada NCR Rework/Scrap.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const trend = @json($k['trend']);
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: trend.map(x => x.d),
        datasets: [{ label: 'Defect Rate (%)', data: trend.map(x => x.v), borderColor: '#2563eb', tension: 0.3 }]
    },
    options: { scales: { y: { beginAtZero: true } } }
});

const pareto = @json($k['pareto']);
new Chart(document.getElementById('paretoChart'), {
    type: 'bar',
    data: {
        labels: Object.keys(pareto),
        datasets: [{ label: 'Jumlah Cacat', data: Object.values(pareto), backgroundColor: '#ef4444' }]
    },
    options: { scales: { y: { beginAtZero: true } } }
});
</script>
@endpush
