@extends('layouts.app')
@section('title', 'Audit Internal')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Audit Internal Mutu (ISO 9001 Klausul 9.2)</h4>
        <small class="text-secondary">Evaluasi kepatuhan proses operasional terhadap SOP dan standar mutu UMKM.</small>
    </div>
</div>

@php $canCreate = in_array(auth()->user()->role, ['mm', 'ow']); @endphp

<div class="row g-3">
    @if($canCreate)
    <div class="col-lg-5">
        <div class="card kc p-3">
            <h6 class="fw-bold mb-3"><i class="bi bi-clipboard2-check me-1 text-primary"></i> Catat / Jadwalkan Audit Internal</h6>
            <form method="post" action="{{ route('audit.store') }}">
                @csrf
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small">Tanggal Audit</label>
                        <input type="date" name="audit_date" value="{{ old('audit_date', date('Y-m-d')) }}" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Status</label>
                        <select name="status" class="form-select form-select-sm" required>
                            <option value="Selesai">Selesai</option>
                            <option value="Dijadwalkan">Dijadwalkan</option>
                            <option value="Tindak Lanjut">Tindak Lanjut</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Area / Proses yang Diaudit</label>
                    <input name="area" value="{{ old('area') }}" class="form-control form-control-sm" required placeholder="Contoh: Produksi Jahit & QC Line 1">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small">Klausul ISO 9001</label>
                        <input name="clause" value="{{ old('clause', '8.5 Produksi & Layanan') }}" class="form-control form-control-sm" placeholder="7.5 / 8.5 / 9.2">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Auditee (Penanggung Jawab)</label>
                        <input name="auditee_name" value="{{ old('auditee_name') }}" class="form-control form-control-sm" placeholder="Supervisor Produksi">
                    </div>
                </div>

                <div class="mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold mb-0">Checklist Evaluasi Audit</label>
                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick="addAuditRow()">+ Tambah Item</button>
                    </div>
                    <div id="auditChecklistWrapper" class="d-flex flex-column gap-2">
                        <div class="border rounded p-2 bg-light">
                            <input name="items[0][question]" class="form-control form-control-sm mb-1" placeholder="Pertanyaan / Kriteria audit (mis. SOP tersedia di area kerja)" value="Dokumen SOP terbaru tersedia dan dipahami operator">
                            <div class="row g-1">
                                <div class="col-5">
                                    <select name="items[0][result]" class="form-select form-select-sm">
                                        <option value="Sesuai">Sesuai</option>
                                        <option value="Observasi">Observasi</option>
                                        <option value="Ketidaksesuaian">Ketidaksesuaian</option>
                                    </select>
                                </div>
                                <div class="col-7">
                                    <input name="items[0][note]" class="form-control form-control-sm" placeholder="Bukti objektif / catatan">
                                </div>
                            </div>
                        </div>
                        <div class="border rounded p-2 bg-light">
                            <input name="items[1][question]" class="form-control form-control-sm mb-1" placeholder="Pertanyaan / Kriteria audit" value="Catatan inspeksi harian diisi lengkap sesuai lot produksi">
                            <div class="row g-1">
                                <div class="col-5">
                                    <select name="items[1][result]" class="form-select form-select-sm">
                                        <option value="Sesuai">Sesuai</option>
                                        <option value="Observasi">Observasi</option>
                                        <option value="Ketidaksesuaian">Ketidaksesuaian</option>
                                    </select>
                                </div>
                                <div class="col-7">
                                    <input name="items[1][note]" class="form-control form-control-sm" placeholder="Bukti objektif / catatan">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small">Ringkasan Hasil Audit</label>
                    <textarea name="summary" rows="2" class="form-control form-control-sm" placeholder="Kesimpulan umum pelaksanaan audit internal...">{{ old('summary') }}</textarea>
                </div>

                <button class="btn btn-iq w-100">Simpan Laporan Audit</button>
            </form>
        </div>
    </div>
    @endif

    <div class="{{ $canCreate ? 'col-lg-7' : 'col-12' }}">
        <div class="card kc p-3">
            <h6 class="fw-bold mb-3">Riwayat & Jadwal Audit Internal</h6>
            <div class="table-responsive">
                <table class="table align-middle small mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Area / Klausul</th>
                            <th>Hasil Checklist</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $a)
                        <tr>
                            <td class="fw-semibold">{{ $a->code }}</td>
                            <td>{{ $a->audit_date->format('d/m/Y') }}</td>
                            <td>
                                <div class="fw-semibold">{{ $a->area }}</div>
                                <div class="text-secondary" style="font-size: 0.75rem;">{{ $a->clause ?: '-' }} | Auditor: {{ $a->auditor->name ?? '-' }}</div>
                            </td>
                            <td>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $a->conformity_count }} Sesuai</span>
                                @if($a->observation_count > 0)
                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle">{{ $a->observation_count }} Obs</span>
                                @endif
                                @if($a->nc_count > 0)
                                    <span class="badge bg-danger">{{ $a->nc_count }} NC</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $a->status === 'Selesai' ? 'success' : ($a->status === 'Tindak Lanjut' ? 'warning text-dark' : 'secondary') }}">
                                    {{ $a->status }}
                                </span>
                                @if($a->ncr)
                                    <div class="mt-1"><a href="{{ route('ncr.show', $a->ncr) }}" class="badge bg-danger text-decoration-none">{{ $a->ncr->code }}</a></div>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('audit.show', $a) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-secondary py-3">Belum ada catatan audit internal.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let auditIdx = 2;
function addAuditRow() {
    const wrap = document.getElementById('auditChecklistWrapper');
    const div = document.createElement('div');
    div.className = 'border rounded p-2 bg-light';
    div.innerHTML = `
        <input name="items[${auditIdx}][question]" class="form-control form-control-sm mb-1" placeholder="Pertanyaan / Kriteria audit...">
        <div class="row g-1">
            <div class="col-5">
                <select name="items[${auditIdx}][result]" class="form-select form-select-sm">
                    <option value="Sesuai">Sesuai</option>
                    <option value="Observasi">Observasi</option>
                    <option value="Ketidaksesuaian">Ketidaksesuaian</option>
                </select>
            </div>
            <div class="col-7">
                <input name="items[${auditIdx}][note]" class="form-control form-control-sm" placeholder="Bukti objektif / catatan">
            </div>
        </div>
    `;
    wrap.appendChild(div);
    auditIdx++;
}
</script>
@endpush
