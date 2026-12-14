@extends('layouts.app')
@section('title', 'Dokumen Mutu')
@section('content')
<h4 class="fw-bold mb-1">Pengendalian Dokumen Mutu</h4>
<p class="text-secondary">Pengelolaan SOP, Instruksi Kerja, dan Formulir beserta riwayat revisi serta unduhan terkendali.</p>

<div class="row g-3">
    @if(auth()->user()->role === 'mm')
    <div class="col-lg-4">
        <div class="card kc p-3">
            <h6 class="fw-bold mb-3">Unggah Dokumen / Revisi Baru</h6>
            <form method="post" action="{{ route('dokumen.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-2">
                    <label class="form-label small">Kode Dokumen</label>
                    <input name="code" value="{{ old('code') }}" class="form-control" required placeholder="SOP-INS-001">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Judul Dokumen</label>
                    <input name="title" value="{{ old('title') }}" class="form-control" required placeholder="SOP Inspeksi Incoming">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Tipe</label>
                    <select name="type" class="form-select" required>
                        <option value="SOP">SOP</option>
                        <option value="Instruksi Kerja">Instruksi Kerja</option>
                        <option value="Formulir">Formulir</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small">File (PDF / DOCX, maks 10MB)</label>
                    <input type="file" name="file" accept=".pdf,.docx" class="form-control" required>
                </div>
                <button class="btn btn-iq w-100"><i class="bi bi-upload me-1"></i> Unggah Dokumen</button>
            </form>
        </div>
    </div>
    @endif

    <div class="{{ auth()->user()->role === 'mm' ? 'col-lg-8' : 'col-12' }}">
        <div class="card kc p-3">
            <div class="table-responsive">
                <table class="table align-middle small mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Judul</th>
                            <th>Tipe</th>
                            <th>Rev</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $doc)
                        <tr>
                            <td class="fw-semibold">{{ $doc->code }}</td>
                            <td>{{ $doc->title }}</td>
                            <td>{{ $doc->type }}</td>
                            <td>Rev {{ $doc->revision }}</td>
                            <td>
                                <span class="badge bg-{{ $doc->status === 'Aktif' ? 'success' : ($doc->status === 'Menunggu' ? 'warning text-dark' : 'secondary') }}">
                                    {{ $doc->status }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('dokumen.download', $doc) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-download"></i> Unduh
                                    </a>
                                    @if(auth()->user()->role === 'mm' && $doc->status === 'Menunggu')
                                        <form method="post" action="{{ route('dokumen.approve', $doc) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-success">
                                                <i class="bi bi-check2-circle"></i> Setujui
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-secondary py-3">Belum ada dokumen mutu.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
