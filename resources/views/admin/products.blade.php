@extends('layouts.app')
@section('title', 'Produk (Admin)')
@section('content')
<h4 class="fw-bold mb-1">Semua Produk Platform</h4>
<p class="text-secondary">Daftar produk lintas UMKM yang terdaftar di platform.</p>

<div class="card kc p-3">
    <div class="table-responsive">
        <table class="table align-middle small mb-0">
            <thead><tr><th>SKU</th><th>Nama Produk</th><th>Harga Satuan</th><th>UMKM ID</th></tr></thead>
            <tbody>
                @forelse($rows as $p)
                <tr>
                    <td class="fw-semibold">{{ $p->sku }}</td>
                    <td>{{ $p->name }}</td>
                    <td>Rp {{ number_format($p->unit_price, 0, ',', '.') }}</td>
                    <td>{{ $p->umkm->name ?? 'Umum' }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-secondary py-3">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
