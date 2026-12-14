@extends('layouts.app')
@section('title', 'Daftar UMKM')
@section('content')
<h4 class="fw-bold mb-1">Daftar UMKM Terdaftar</h4>
<p class="text-secondary">Monitoring isolasi multi-tenant UMKM di platform IQMS.</p>

<div class="card kc p-3">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead><tr><th>ID</th><th>Nama UMKM</th><th>Industri</th><th>Jumlah Akun</th><th>Jumlah Produk</th><th>Batas Defect (In/Proc/Fin)</th></tr></thead>
            <tbody>
                @forelse($rows as $m)
                <tr>
                    <td>{{ $m->id }}</td>
                    <td class="fw-semibold">{{ $m->name }}</td>
                    <td>{{ $m->industry ?: '-' }}</td>
                    <td>{{ $m->users_count }}</td>
                    <td>{{ $m->products_count }}</td>
                    <td>{{ $m->limit_incoming }}% / {{ $m->limit_inprocess }}% / {{ $m->limit_final }}%</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-secondary py-3">Belum ada UMKM terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
