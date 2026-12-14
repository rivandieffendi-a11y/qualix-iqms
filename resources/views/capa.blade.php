@extends('layouts.app')
@section('title', 'CAPA')
@section('content')
<h4 class="fw-bold mb-1">Corrective & Preventive Action (CAPA)</h4>
<p class="text-secondary">Pelacakan tindakan perbaikan dan pencegahan atas temuan NCR.</p>

@if($wajib->isNotEmpty())
<div class="alert alert-warning">
    <strong>NCR Mayor Wajib CAPA:</strong>
    @foreach($wajib as $w)
        <a href="{{ route('ncr.show', $w) }}" class="badge bg-danger text-decoration-none ms-1">{{ $w->code }}</a>
    @endforeach
</div>
@endif

<div class="card kc p-3">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead><tr><th>Kode CAPA</th><th>NCR</th><th>PIC</th><th>Tenggat</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($rows as $c)
                <tr>
                    <td class="fw-semibold">{{ $c->code }}</td>
                    <td><a href="{{ route('ncr.show', $c->ncr_id) }}">{{ $c->ncr->code ?? '-' }}</a></td>
                    <td>{{ $c->pic->name ?? '-' }}</td>
                    <td>{{ $c->due_date->format('d/m/Y') }}</td>
                    <td><span class="badge bg-{{ $c->status === 'Closed' ? 'success' : ($c->status === 'In Progress' ? 'info text-dark' : 'secondary') }}">{{ $c->status }}</span></td>
                    <td class="d-flex gap-1">
                        @if(auth()->user()->role === 'sv' && $c->status === 'Open')
                            <form method="post" action="{{ route('capa.progress', $c) }}">@csrf
                                <button class="btn btn-sm btn-primary">Mulai Progres</button>
                            </form>
                        @endif
                        @if(auth()->user()->role === 'mm' && $c->status === 'In Progress')
                            <form method="post" action="{{ route('capa.verify', $c) }}">@csrf
                                <button class="btn btn-sm btn-success">Verifikasi & Tutup</button>
                            </form>
                        @endif
                        <a href="{{ route('ncr.show', $c->ncr_id) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-secondary py-3">Belum ada data CAPA.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
