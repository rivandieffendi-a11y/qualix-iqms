@extends('layouts.app')
@section('title', 'Master Data')
@section('topbar_title', 'Master Data')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">GLOBAL REFERENCE CATALOG</div>
        <h2 class="text-3xl font-bold text-forest">Master Data</h2>
        <p class="text-sm text-slate-500 mt-1">Standard garment product references, defect types, and baseline tolerances.</p>
    </div>
    <button type="button" onclick="openModal('newMasterModal')" class="px-5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition">
        + Add Master Product
    </button>
</div>

<div class="bg-white rounded-2xl border border-borderline overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-borderline">
        <h3 class="font-bold text-base text-forest">Global SKU catalog</h3>
        <p class="text-xs text-slate-400">Shared reference only · tenant pricing remains isolated</p>
    </div>
    <table class="w-full text-left border-collapse text-sm">
        <thead>
            <tr class="border-b border-borderline text-[11px] font-semibold tracking-wider text-slate-400 uppercase bg-canvas/50">
                <th class="px-6 py-3.5">Master SKU</th>
                <th class="px-6 py-3.5">Product Name</th>
                <th class="px-6 py-3.5">Category</th>
                <th class="px-6 py-3.5 text-right">Reference Unit Price</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-borderline">
            @foreach($products as $p)
            <tr>
                <td class="px-6 py-4 font-semibold text-forest">{{ $p->sku }}</td>
                <td class="px-6 py-4">{{ $p->name }}</td>
                <td class="px-6 py-4 text-slate-600">{{ $p->category }}</td>
                <td class="px-6 py-4 text-right font-semibold">Rp {{ number_format($p->unit_price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-borderline p-6">
        <h3 class="font-bold text-base text-forest mb-4">Defect Types</h3>
        <div class="space-y-2 mb-4">
            @foreach($defectTypes as $dt)
                <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-borderline text-sm">
                    <span>{{ $dt->name }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $dt->default_severity === 'Major' ? 'bg-[#FEE2E2] text-[#B91C1C]' : 'bg-[#FEF3C7] text-[#B45309]' }}">{{ $dt->default_severity }}</span>
                </div>
            @endforeach
        </div>
        <form method="post" action="{{ route('admin.master.defects.store') }}" class="flex gap-2">
            @csrf
            <input name="name" required placeholder="New defect type..." class="flex-1 px-3 py-2 rounded-xl border border-borderline text-sm">
            <select name="default_severity" class="px-3 py-2 rounded-xl border border-borderline text-sm bg-white">
                <option value="Minor">Minor</option>
                <option value="Major">Major</option>
            </select>
            <button class="px-4 py-2 rounded-xl bg-forest text-white text-xs font-semibold">Add</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-borderline p-6">
        <h3 class="font-bold text-base text-forest mb-4">Tenant Acceptance Criteria</h3>
        <div class="space-y-2 max-h-72 overflow-y-auto">
            @foreach($criteria as $cr)
                <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-borderline text-sm">
                    <div>
                        <div class="font-semibold text-forest">{{ $cr->organization->name ?? 'Global' }}</div>
                        <div class="text-xs text-slate-400 uppercase">{{ $cr->stage }}</div>
                    </div>
                    <span class="font-bold text-forest">{{ $cr->max_defect_rate }}%</span>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div id="newMasterModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-borderline w-full max-w-md shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-borderline flex justify-between items-center">
            <h3 class="font-bold text-base text-forest">Add Master Product</h3>
            <button onclick="closeModal('newMasterModal')" class="text-slate-400 hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form method="post" action="{{ route('admin.master.products.store') }}" class="p-6 space-y-3.5">
            @csrf
            <div><label class="block text-xs font-semibold text-forest mb-1">Master SKU</label><input name="sku" required placeholder="MST-KMJ-09" class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm"></div>
            <div><label class="block text-xs font-semibold text-forest mb-1">Product Name</label><input name="name" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm"></div>
            <div><label class="block text-xs font-semibold text-forest mb-1">Category</label><input name="category" value="Garments" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm"></div>
            <div><label class="block text-xs font-semibold text-forest mb-1">Reference Unit Price (Rp)</label><input type="number" name="unit_price" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm"></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('newMasterModal')" class="px-4 py-2 rounded-xl border border-borderline text-sm font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-forest text-white text-sm font-semibold">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection
