@extends('layouts.app')
@section('title', 'Produk Saya')
@section('content')
<h4 class="fw-bold mb-1">Produk UMKM</h4>
<p class="text-secondary">Daftar produk dan harga satuan untuk estimasi biaya mutu buruk (COPQ).</p>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card kc p-3">
            <div class="table-responsive">
                <table class="table align-middle small mb-0">
                    <thead><tr><th>SKU</th><th>Nama Produk</th><th>Harga Satuan</th></tr></thead>
                    <tbody>
                        @forelse($rows as $p)
                        <tr>
                            <td class="fw-semibold">{{ $p->sku }}</td>
                            <td>{{ $p->name }}</td>
                            <td>Rp {{ number_format($p->unit_price, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-secondary py-3">Belum ada produk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card kc p-3">
            <h6 class="fw-bold mb-3">Tambah Produk Baru</h6>
            <form method="post" action="{{ route('produk.saya.store') }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label small">SKU</label>
                    <input name="sku" value="{{ old('sku') }}" class="form-control" placeholder="BTK-001" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Nama Produk</label>
                    <input name="name" value="{{ old('name') }}" class="form-control" placeholder="Batik Parang" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Harga Satuan (Rp)</label>
                    <input type="number" name="unit_price" value="{{ old('unit_price') }}" class="form-control" placeholder="150000" required>
                </div>
                <button class="btn btn-iq w-100">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
