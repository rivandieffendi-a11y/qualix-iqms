@extends('layouts.app')
@section('title', 'Inspeksi Mutu')
@section('content')
<h4 class="fw-bold mb-1">Inspeksi Mutu Digital</h4>
<p class="text-secondary">Batas toleransi defect rate: Incoming {{ $lim['incoming'] }}%, In-Process {{ $lim['in-process'] }}%, Final {{ $lim['final'] }}%.</p>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card kc p-3">
            <h6 class="fw-bold mb-3">Catat Inspeksi Baru</h6>
            <form method="post" action="{{ route('inspeksi.store') }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label small">Tahap Inspeksi</label>
                    <select name="stage" class="form-select" required>
                        <option value="incoming">Incoming (Bahan Baku)</option>
                        <option value="in-process">In-Process (Proses)</option>
                        <option value="final">Final (Produk Jadi)</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Produk</label>
                    <select name="product_id" class="form-select" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}">{{ $p->sku }} - {{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Nomor Lot / Batch</label>
                    <input name="lot" value="{{ old('lot') }}" class="form-control" required placeholder="L001">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Tanggal Inspeksi</label>
                    <input type="date" name="inspected_at" value="{{ old('inspected_at', date('Y-m-d')) }}" class="form-control" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small">Jumlah Sampel</label>
                        <input type="number" name="sample_qty" value="{{ old('sample_qty', 100) }}" min="1" class="form-control" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Jumlah Cacat</label>
                        <input type="number" name="defect_qty" value="{{ old('defect_qty', 0) }}" min="0" class="form-control" required>
                    </div>
                </div>
                <button class="btn btn-iq w-100">Simpan Inspeksi</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card kc p-3">
            <h6 class="fw-bold mb-3">10 Inspeksi Terakhir</h6>
            <div class="table-responsive">
                <table class="table align-middle small mb-0">
                    <thead><tr><th>Kode</th><th>Tanggal</th><th>Tahap</th><th>Produk</th><th>Lot</th><th>Sampel / Cacat</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($rows as $i)
                        <tr>
                            <td class="fw-semibold">{{ $i->code }}</td>
                            <td>{{ $i->inspected_at->format('d/m/Y') }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $i->stage }}</span></td>
                            <td>{{ $i->product->name ?? '-' }}</td>
                            <td>{{ $i->lot }}</td>
                            <td>{{ $i->sample_qty }} / {{ $i->defect_qty }} ({{ round($i->defect_qty / $i->sample_qty * 100, 1) }}%)</td>
                            <td>
                                @if($i->passed)
                                    <span class="badge bg-success">LOLOS</span>
                                @else
                                    <span class="badge bg-danger">GAGAL</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-secondary py-3">Belum ada data inspeksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
