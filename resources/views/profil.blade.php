@extends('layouts.app')
@section('title', 'Profil UMKM')
@section('content')
<h4 class="fw-bold mb-1">Profil & Standar Mutu UMKM</h4>
<p class="text-secondary">Atur identitas UMKM dan batas maksimal defect rate untuk setiap tahap inspeksi.</p>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card kc p-4">
            <form method="post" action="{{ route('profil.update') }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Nama UMKM</label>
                        <input name="name" value="{{ old('name', $umkm->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Bidang Industri</label>
                        <input name="industry" value="{{ old('industry', $umkm->industry) }}" class="form-control" placeholder="Contoh: Konveksi / Batik">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">No. Telepon</label>
                        <input name="phone" value="{{ old('phone', $umkm->phone) }}" class="form-control" placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Alamat</label>
                        <input name="address" value="{{ old('address', $umkm->address) }}" class="form-control">
                    </div>
                    <hr class="my-2">
                    <h6 class="fw-bold mb-0">Batas Toleransi Defect Rate (%)</h6>
                    <div class="col-md-4">
                        <label class="form-label small">Incoming (%)</label>
                        <input type="number" step="0.1" name="limit_incoming" value="{{ old('limit_incoming', $umkm->limit_incoming) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">In-Process (%)</label>
                        <input type="number" step="0.1" name="limit_inprocess" value="{{ old('limit_inprocess', $umkm->limit_inprocess) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Final (%)</label>
                        <input type="number" step="0.1" name="limit_final" value="{{ old('limit_final', $umkm->limit_final) }}" class="form-control" required>
                    </div>
                </div>
                <button class="btn btn-iq mt-4 px-4">Simpan Profil</button>
            </form>
        </div>
    </div>
</div>
@endsection
