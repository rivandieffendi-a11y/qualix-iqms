@extends('layouts.app')
@section('title', 'Detail ' . $n->code)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">{{ $n->code }}</h4>
        <small class="text-secondary">Detail Ketidaksesuaian & Tindak Lanjut CAPA</small>
    </div>
    <a href="{{ route('ncr.index') }}" class="btn btn-sm btn-outline-secondary">Kembali ke Daftar NCR</a>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card kc p-4 mb-3">
            <h6 class="fw-bold mb-3">Informasi NCR</h6>
            <table class="table table-sm small mb-3">
                <tr><th width="140">Produk</th><td>{{ $n->product->sku ?? '' }} - {{ $n->product->name ?? '-' }}</td></tr>
                <tr><th>Lot</th><td>{{ $n->lot }}</td></tr>
                <tr><th>Jenis Cacat</th><td>{{ $n->defect_type }}</td></tr>
                <tr><th>Jumlah</th><td>{{ $n->qty }} unit</td></tr>
                <tr><th>Severity</th><td><span class="badge bg-{{ $n->severity === 'Mayor' ? 'danger' : 'warning text-dark' }}">{{ $n->severity }}</span></td></tr>
                <tr><th>Disposisi</th><td>{{ $n->disposition }}</td></tr>
                <tr><th>Status</th><td><span class="badge bg-{{ $n->status === 'Closed' ? 'success' : ($n->status === 'In Progress' ? 'info text-dark' : 'secondary') }}">{{ $n->status }}</span></td></tr>
                <tr><th>Deskripsi</th><td>{{ $n->description ?: '-' }}</td></tr>
            </table>
            @if($n->photo_path)
                <div class="mb-3">
                    <div class="small fw-semibold mb-1">Bukti Foto:</div>
                    <img src="{{ asset('storage/' . $n->photo_path) }}" class="img-fluid rounded border" style="max-height: 220px;">
                </div>
            @endif

            <div class="d-flex gap-2">
                @if(auth()->user()->role === 'sv' && $n->status === 'Open')
                    <form method="post" action="{{ route('ncr.start', $n) }}">@csrf
                        <button class="btn btn-primary btn-sm">Mulai Penanganan</button>
                    </form>
                @endif
                @if(auth()->user()->role === 'mm' && $n->status !== 'Closed' && !$n->capa && $n->severity !== 'Mayor')
                    <form method="post" action="{{ route('ncr.close', $n) }}">@csrf
                        <button class="btn btn-success btn-sm">Tutup NCR</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        @if($n->capa)
            <div class="card kc p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">CAPA: {{ $n->capa->code }}</h6>
                    <span class="badge bg-{{ $n->capa->status === 'Closed' ? 'success' : ($n->capa->status === 'In Progress' ? 'info text-dark' : 'secondary') }}">{{ $n->capa->status }}</span>
                </div>
                <div class="small mb-2"><strong>Analisis 5-Why:</strong></div>
                <ol class="small ps-3 mb-3">
                    @foreach($n->capa->why as $w)
                        <li>{{ $w }}</li>
                    @endforeach
                </ol>
                <div class="small mb-2"><strong>Tindakan Korektif:</strong><br>{{ $n->capa->corrective }}</div>
                <div class="small mb-2"><strong>Tindakan Preventif:</strong><br>{{ $n->capa->preventive }}</div>
                <div class="small mb-3"><strong>PIC:</strong> {{ $n->capa->pic->name ?? '-' }} | <strong>Tenggat:</strong> {{ $n->capa->due_date->format('d/m/Y') }}</div>
                <div class="d-flex gap-2">
                    @if(auth()->user()->role === 'sv' && $n->capa->status === 'Open')
                        <form method="post" action="{{ route('capa.progress', $n->capa) }}">@csrf
                            <button class="btn btn-sm btn-primary">Mulai Progres CAPA</button>
                        </form>
                    @endif
                    @if(auth()->user()->role === 'mm' && $n->capa->status === 'In Progress')
                        <form method="post" action="{{ route('capa.verify', $n->capa) }}">@csrf
                            <button class="btn btn-sm btn-success">Verifikasi & Tutup</button>
                        </form>
                    @endif
                </div>
            </div>
        @elseif(auth()->user()->role === 'mm')
            <div class="card kc p-4">
                <h6 class="fw-bold mb-3">Buat CAPA (5-Why)</h6>
                <form method="post" action="{{ route('capa.store', $n) }}">
                    @csrf
                    @for($i = 0; $i < 5; $i++)
                        <div class="mb-2">
                            <input name="why[]" value="{{ old('why.' . $i) }}" class="form-control form-control-sm" required placeholder="Why {{ $i + 1 }}...">
                        </div>
                    @endfor
                    <div class="mb-2">
                        <label class="form-label small">Tindakan Korektif</label>
                        <textarea name="corrective" rows="2" class="form-control form-control-sm" required>{{ old('corrective') }}</textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Tindakan Preventif</label>
                        <textarea name="preventive" rows="2" class="form-control form-control-sm" required>{{ old('preventive') }}</textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small">PIC</label>
                            <select name="pic_id" class="form-select form-select-sm" required>
                                @foreach($pics as $pic)
                                    <option value="{{ $pic->id }}">{{ $pic->name }} ({{ strtoupper($pic->role) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Tenggat</label>
                            <input type="date" name="due_date" value="{{ old('due_date', now()->addDays(14)->format('Y-m-d')) }}" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <button class="btn btn-iq w-100">Simpan CAPA</button>
                </form>
            </div>
        @else
            <div class="card kc p-4 text-secondary small">Belum ada CAPA untuk NCR ini.</div>
        @endif
    </div>
</div>
@endsection
