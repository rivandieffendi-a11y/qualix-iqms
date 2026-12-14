@extends('layouts.app')
@section('title', 'Manajemen Tim')
@section('content')
@php $rn = ['ow'=>'Pemilik','qc'=>'QC Inspector','sv'=>'Supervisor','mm'=>'Manajer Mutu']; @endphp
<h4 class="fw-bold mb-1">Tim UMKM</h4>
<p class="text-secondary">Undang anggota tim untuk operasional QC, Supervisor, dan Manajer Mutu.</p>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card kc p-3">
            <div class="table-responsive">
                <table class="table align-middle small mb-0">
                    <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($rows as $u)
                        <tr>
                            <td class="fw-semibold">{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $rn[$u->role] ?? $u->role }}</td>
                            <td>
                                @if($u->id === auth()->id())
                                    <span class="badge bg-primary">Anda (Aktif)</span>
                                @else
                                    <form method="post" action="{{ route('tim.toggle', $u) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-{{ $u->is_active ? 'success' : 'secondary' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card kc p-3">
            <h6 class="fw-bold mb-3">Tambah Anggota Tim</h6>
            <form method="post" action="{{ route('tim.store') }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label small">Nama Lengkap</label>
                    <input name="name" value="{{ old('name') }}" class="form-control" required placeholder="Andi QC">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Email</label>
                    <input name="email" type="email" value="{{ old('email') }}" class="form-control" required placeholder="andi@test.com">
                </div>
                <div class="mb-2">
                    <label class="form-label small">Peran</label>
                    <select name="role" class="form-select" required>
                        <option value="qc" {{ old('role')=='qc'?'selected':'' }}>QC Inspector</option>
                        <option value="sv" {{ old('role')=='sv'?'selected':'' }}>Supervisor</option>
                        <option value="mm" {{ old('role')=='mm'?'selected':'' }}>Manajer Mutu</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Password (opsional, default: Pass1234)</label>
                    <input name="password" type="password" class="form-control" placeholder="Min. 6 karakter">
                </div>
                <button class="btn btn-iq w-100">Tambah Anggota</button>
            </form>
        </div>
    </div>
</div>
@endsection
