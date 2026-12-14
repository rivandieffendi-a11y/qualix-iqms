@extends('layouts.app')
@section('title', 'Settings')
@section('topbar_title', 'Settings')
@section('content')
<div class="mb-6">
    <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">WORKSPACE CONFIGURATION</div>
    <h2 class="text-3xl font-bold text-forest">Settings</h2>
    <p class="text-sm text-slate-500 mt-1">Configure organization details, quality tolerances, and COPQ costs.</p>
</div>

{{-- Pill Tabs --}}
<div class="inline-flex bg-white border border-borderline rounded-2xl p-1 mb-6">
    <a href="{{ route('settings.index', ['tab' => 'profile']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ $tab === 'profile' ? 'bg-forest text-white' : 'text-slate-600 hover:text-forest' }}">
        Workspace &amp; tolerances
    </a>
    <a href="{{ route('settings.index', ['tab' => 'catalog']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ $tab === 'catalog' ? 'bg-forest text-white' : 'text-slate-600 hover:text-forest' }}">
        Product cost catalog
    </a>
</div>

@if($tab === 'profile')
<form method="post" action="{{ route('settings.profile') }}" class="space-y-6">
    @csrf @method('PUT')
    <div class="bg-white rounded-2xl border border-borderline p-6">
        <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">ORGANIZATION</div>
        <h3 class="text-lg font-bold text-forest mb-5">Workspace profile</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Company name</label>
                <input name="name" value="{{ old('name', $org->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Industry sector</label>
                <input name="industry" value="{{ old('industry', $org->industry) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Phone</label>
                <input name="phone" value="{{ old('phone', $org->phone) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Address</label>
                <input name="address" value="{{ old('address', $org->address) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-borderline p-6">
        <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">ACCEPTANCE RULES</div>
        <h3 class="text-lg font-bold text-forest mb-5">Defect rate thresholds (%)</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Incoming (%)</label>
                <input type="number" step="0.1" name="limit_incoming" value="{{ old('limit_incoming', $org->limit_incoming) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">In-Process (%)</label>
                <input type="number" step="0.1" name="limit_inprocess" value="{{ old('limit_inprocess', $org->limit_inprocess) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Final (%)</label>
                <input type="number" step="0.1" name="limit_final" value="{{ old('limit_final', $org->limit_final) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
        </div>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover">Save changes</button>
    </div>
</form>
@else
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-borderline overflow-hidden">
        <div class="px-6 py-4 border-b border-borderline">
            <h3 class="font-bold text-base text-forest">Garment SKU catalog</h3>
            <p class="text-xs text-slate-400">Used for automatic COPQ calculation (unit price in IDR)</p>
        </div>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-borderline text-[11px] font-semibold tracking-wider text-slate-400 uppercase bg-canvas/50">
                    <th class="px-6 py-3.5">SKU</th>
                    <th class="px-6 py-3.5">Product Name</th>
                    <th class="px-6 py-3.5">Category</th>
                    <th class="px-6 py-3.5 text-right">Unit Price</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-borderline text-sm">
                @forelse($products as $p)
                    <tr>
                        <td class="px-6 py-4 font-semibold text-forest">{{ $p->sku }}</td>
                        <td class="px-6 py-4">{{ $p->name }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $p->category }}</td>
                        <td class="px-6 py-4 text-right font-semibold">Rp {{ number_format($p->unit_price, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-400">No products in catalog yet. Add your first product below.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-2xl border border-borderline p-6">
        <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">CATALOG</div>
        <h3 class="text-lg font-bold text-forest mb-4">Add product</h3>
        <form method="post" action="{{ route('settings.products.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Product SKU</label>
                    <input name="sku" value="{{ old('sku') }}" required placeholder="KMJ-05" class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Product name</label>
                    <input name="name" value="{{ old('name') }}" required placeholder="Kemeja Batik Slim Fit" class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Category</label>
                    <input name="category" value="{{ old('category', 'Garments') }}" placeholder="Garments" class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Unit price (Rp)</label>
                    <input type="number" name="unit_price" value="{{ old('unit_price') }}" min="0" required placeholder="95000" class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm">
                </div>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover">+ Add product</button>
        </form>
    </div>
</div>
@endif
@endsection
