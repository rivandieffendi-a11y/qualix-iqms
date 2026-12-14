@extends('layouts.app')
@section('title', 'Detail ' . $audit->code)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">{{ $audit->code }} — {{ $audit->area }}</h4>
        <small class="text-secondary">Berita Acara Audit Internal Mutu ({{ $audit->clause ?: 'ISO 9001' }})</small>
    </div>
    <div class="d-flex gap-2 no-print">
        <button onclick="window.print()" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i> Cetak</button>
        <a href="{{ route('audit.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card kc p-4 mb-3">
            <h6 class="fw-bold mb-3">Informasi Pelaksanaan Audit</h6>
            <table class="table table-sm small mb-3">
                <tr><th width="140">Kode Audit</th><td class="fw-semibold">{{ $audit->code }}</td></tr>
                <tr><th>Tanggal Audit</th><td>{{ $audit->audit_date->format('d/m/Y') }}</td></tr>
                <tr><th>Area / Proses</th><td>{{ $audit->area }}</td></tr>
                <tr><th>Klausul Standar</th><td>{{ $audit->clause ?: '-' }}</td></tr>
                <tr><th>Auditor</th><td>{{ $audit->auditor->name ?? '-' }}</td></tr>
                <tr><th>Auditee</th><td>{{ $audit->auditee_name ?: '-' }}</td></tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <span class="badge bg-{{ $audit->status === 'Selesai' ? 'success' : ($audit->status === 'Tindak Lanjut' ? 'warning text-dark' : 'secondary') }}">
                            {{ $audit->status }}
                        </span>
                    </td>
                </tr>
                @if($audit->ncr)
                <tr>
                    <th>NCR Tindak Lanjut</th>
                    <td><a href="{{ route('ncr.show', $audit->ncr) }}" class="badge bg-danger text-decoration-none">{{ $audit->ncr->code }} ({{ $audit->ncr->status }})</a></td>
                </tr>
                @endif
            </table>

            <div class="small mb-3">
                <strong>Ringkasan & Kesimpulan Audit:</strong>
                <p class="text-secondary mb-0 mt-1">{{ $audit->summary ?: 'Tidak ada catatan ringkasan tambahan.' }}</p>
            </div>

            @if(in_array(auth()->user()->role, ['mm', 'ow']) && $audit->status !== 'Selesai')
                <form method="post" action="{{ route('audit.complete', $audit) }}" class="no-print">
                    @csrf
                    <button class="btn btn-sm btn-success w-100"><i class="bi bi-check-circle me-1"></i> Tandai Audit Selesai</button>
                </form>
            @endif
        </div>

        @if(auth()->user()->role === 'mm' && !$audit->ncr_id)
        <div class="card kc p-4 no-print">
            <h6 class="fw-bold mb-2 text-danger"><i class="bi bi-exclamation-octagon me-1"></i> Tindak Lanjut Temuan ke NCR</h6>
            <p class="text-secondary small mb-3">Jika audit menemukan ketidaksesuaian (NC), buat NCR agar dapat ditangani melalui CAPA 5-Why.</p>
            <form method="post" action="{{ route('audit.create_ncr', $audit) }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label small">Produk Terkait</label>
                    <select name="product_id" class="form-select form-select-sm" required>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}">{{ $p->sku }} - {{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small">Lot / Batch</label>
                        <input name="lot" value="AUD-{{ $audit->id }}" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Jumlah Terdampak</label>
                        <input type="number" name="qty" value="{{ max(1, $audit->nc_count) }}" min="1" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Jenis Ketidaksesuaian</label>
                    <input name="defect_type" value="Temuan Audit: {{ $audit->area }}" class="form-control form-control-sm" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small">Severity</label>
                        <select name="severity" class="form-select form-select-sm" required>
                            <option value="Mayor">Mayor (Wajib CAPA)</option>
                            <option value="Minor">Minor</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Disposisi</label>
                        <select name="disposition" class="form-select form-select-sm" required>
                            <option value="Rework">Rework</option>
                            <option value="Terima bersyarat">Terima bersyarat</option>
                            <option value="Scrap">Scrap</option>
                        </select>
                    </div>
                </div>
                <button class="btn btn-sm btn-danger w-100">Buat NCR dari Temuan Audit</button>
            </form>
        </div>
        @endif
    </div>

    <div class="col-lg-7">
        <div class="card kc p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Rincian Checklist Evaluasi</h6>
                <div class="d-flex gap-1 small">
                    <span class="badge bg-success">{{ $audit->conformity_count }} Sesuai</span>
                    <span class="badge bg-warning text-dark">{{ $audit->observation_count }} Observasi</span>
                    <span class="badge bg-danger">{{ $audit->nc_count }} Ketidaksesuaian</span>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle small mb-0">
                    <thead>
                        <tr>
                            <th width="40">#</th>
                            <th>Kriteria / Pertanyaan Audit</th>
                            <th width="130">Hasil</th>
                            <th>Catatan / Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($audit->checklist ?? [] as $idx => $item)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td>{{ $item['question'] ?? '-' }}</td>
                            <td>
                                @php $res = $item['result'] ?? 'Sesuai'; @endphp
                                <span class="badge bg-{{ $res === 'Sesuai' ? 'success' : ($res === 'Observasi' ? 'warning text-dark' : 'danger') }}">
                                    {{ $res }}
                                </span>
                            </td>
                            <td>{{ $item['note'] ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-secondary py-3">Tidak ada item checklist tercatat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
