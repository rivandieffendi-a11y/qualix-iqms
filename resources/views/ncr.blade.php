@extends('layouts.app')
@section('title', 'NCR (Ketidaksesuaian)')
@section('content')
<h4 class="fw-bold mb-1">Non-Conformance Report (NCR)</h4>
<p class="text-secondary">Pencatatan ketidaksesuaian produk dan disposisi penanganan.</p>

<div class="row g-3">
    @if(auth()->user()->role === 'qc')
    <div class="col-lg-4">
        <div class="card kc p-3">
            <h6 class="fw-bold mb-3">Buat NCR Baru</h6>
            <form method="post" action="{{ route('ncr.store') }}" enctype="multipart/form-data">
                @csrf
                @if($from)
                    <input type="hidden" name="inspection_id" value="{{ $from->id }}">
                    <div class="alert alert-info py-2 small">Dari Inspeksi: <strong>{{ $from->code }}</strong> (Lot {{ $from->lot }})</div>
                @endif
                <div class="mb-2">
                    <label class="form-label small">Produk</label>
                    <select name="product_id" class="form-select" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" {{ ($from && $from->product_id == $p->id) ? 'selected' : '' }}>{{ $p->sku }} - {{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Lot / Batch</label>
                    <input name="lot" value="{{ old('lot', $from->lot ?? '') }}" class="form-control" required placeholder="L002">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Jenis Cacat</label>
                    <input name="defect_type" value="{{ old('defect_type') }}" class="form-control" required placeholder="Contoh: Warna tidak rata">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small">Jumlah Cacat</label>
                        <input type="number" name="qty" value="{{ old('qty', $from->defect_qty ?? 1) }}" min="1" class="form-control" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Severity</label>
                        <select name="severity" class="form-select" required>
                            <option value="Mayor">Mayor</option>
                            <option value="Minor">Minor</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Disposisi</label>
                    <select name="disposition" class="form-select" required>
                        <option value="Rework">Rework</option>
                        <option value="Scrap">Scrap</option>
                        <option value="Terima bersyarat">Terima bersyarat</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Deskripsi (opsional)</label>
                    <textarea name="description" rows="2" class="form-control">{{ old('description') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Bukti Foto (opsional)</label>
                    <input type="file" name="photo" accept="image/*" class="form-control form-control-sm">
                </div>
                <button class="btn btn-iq w-100">Simpan NCR</button>
            </form>
        </div>
    </div>
    @endif

    <div class="{{ auth()->user()->role === 'qc' ? 'col-lg-8' : 'col-12' }}">
        <div class="card kc p-3">
            <form method="get" class="row g-2 mb-3">
                <div class="col-md-4"><input name="q" value="{{ $f['q'] ?? '' }}" class="form-control form-control-sm" placeholder="Cari kode, lot, jenis cacat..."></div>
                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        @foreach(['Open','In Progress','Closed'] as $s)
                            <option value="{{ $s }}" {{ ($f['status'] ?? '') === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="severity" class="form-select form-select-sm">
                        <option value="">Semua Severity</option>
                        <option value="Mayor" {{ ($f['severity'] ?? '') === 'Mayor' ? 'selected' : '' }}>Mayor</option>
                        <option value="Minor" {{ ($f['severity'] ?? '') === 'Minor' ? 'selected' : '' }}>Minor</option>
                    </select>
                </div>
                <div class="col-md-2"><button class="btn btn-sm btn-outline-primary w-100">Filter</button></div>
            </form>
            <div class="table-responsive">
                <table class="table align-middle small mb-0">
                    <thead><tr><th>Kode</th><th>Produk</th><th>Lot</th><th>Jenis Cacat</th><th>Qty</th><th>Severity</th><th>Disposisi</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @forelse($rows as $n)
                        <tr>
                            <td class="fw-semibold">{{ $n->code }}</td>
                            <td>{{ $n->product->name ?? '-' }}</td>
                            <td>{{ $n->lot }}</td>
                            <td>{{ $n->defect_type }}</td>
                            <td>{{ $n->qty }}</td>
                            <td><span class="badge bg-{{ $n->severity === 'Mayor' ? 'danger' : 'warning text-dark' }}">{{ $n->severity }}</span></td>
                            <td>{{ $n->disposition }}</td>
                            <td><span class="badge bg-{{ $n->status === 'Closed' ? 'success' : ($n->status === 'In Progress' ? 'info text-dark' : 'secondary') }}">{{ $n->status }}</span></td>
                            <td><a href="{{ route('ncr.show', $n) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                        </tr>
                        @empty
                        <tr><td colspan="9" class="text-center text-secondary py-3">Belum ada data NCR.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
