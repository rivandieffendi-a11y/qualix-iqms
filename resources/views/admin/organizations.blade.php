@extends('layouts.app')
@section('title', 'Organizations')
@section('topbar_title', 'Organizations')
@section('content')
<div class="mb-6">
    <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">TENANT GOVERNANCE</div>
    <h2 class="text-3xl font-bold text-forest">Organizations (UMKM)</h2>
    <p class="text-sm text-slate-500 mt-1">Registered SME directory and tenant-isolation status.</p>
</div>

<form method="get" class="bg-white rounded-2xl border border-borderline p-4 mb-5 flex flex-wrap gap-3 items-center">
    <input name="q" value="{{ $f['q'] ?? '' }}" placeholder="Search organization..." class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-borderline text-sm">
    <select name="industry" class="px-3.5 py-2 rounded-xl border border-borderline text-sm bg-white">
        <option value="">All industries</option>
        @foreach($industries as $ind)
            <option value="{{ $ind }}" {{ ($f['industry'] ?? '') === $ind ? 'selected' : '' }}>{{ $ind }}</option>
        @endforeach
    </select>
    <button class="px-4 py-2 rounded-xl border border-borderline text-sm font-semibold text-forest hover:bg-canvas">Filter</button>
</form>

<div class="bg-white rounded-2xl border border-borderline overflow-hidden">
    <div class="px-6 py-4 border-b border-borderline">
        <h3 class="font-bold text-base text-forest">Registered organizations</h3>
        <p class="text-xs text-slate-400">{{ $rows->count() }} isolated tenant workspaces</p>
    </div>
    <table class="w-full text-left border-collapse text-sm">
        <thead>
            <tr class="border-b border-borderline text-[11px] font-semibold tracking-wider text-slate-400 uppercase bg-canvas/50">
                <th class="px-6 py-3.5">Organization ID</th>
                <th class="px-6 py-3.5">SME Name</th>
                <th class="px-6 py-3.5">Industry</th>
                <th class="px-6 py-3.5">Users</th>
                <th class="px-6 py-3.5">Workspace</th>
                <th class="px-6 py-3.5">Isolation</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-borderline">
            @foreach($rows as $o)
            <tr>
                <td class="px-6 py-4 font-semibold text-forest">{{ $o->code }}</td>
                <td class="px-6 py-4 font-medium">{{ $o->name }}</td>
                <td class="px-6 py-4 text-slate-600">{{ $o->industry }}</td>
                <td class="px-6 py-4">{{ $o->users_count }}</td>
                <td class="px-6 py-4">{{ $o->status }}</td>
                <td class="px-6 py-4"><span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#DCFCE7] text-[#15803D]">Isolated</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
