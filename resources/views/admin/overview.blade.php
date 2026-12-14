@extends('layouts.app')
@section('title', 'Platform Overview')
@section('topbar_title', 'Overview')
@section('content')
<div class="mb-6">
    <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">PLATFORM GOVERNANCE</div>
    <h2 class="text-3xl font-bold text-forest">System Administration</h2>
    <p class="text-sm text-slate-500 mt-1">Cross-tenant overview of registered SMEs, active accounts, and master data.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="text-xs text-slate-500 mb-1">Organizations</div>
        <div class="text-3xl font-bold text-forest">{{ $orgsCount }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="text-xs text-slate-500 mb-1">Total Users</div>
        <div class="text-3xl font-bold text-forest">{{ $usersCount }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="text-xs text-slate-500 mb-1">Active Accounts</div>
        <div class="text-3xl font-bold text-[#15803D]">{{ $activeUsersCount }}</div>
    </div>
    <div class="bg-white rounded-2xl border border-borderline p-5">
        <div class="text-xs text-slate-500 mb-1">Global Master SKUs</div>
        <div class="text-3xl font-bold text-forest">{{ $masterProductsCount }}</div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-borderline overflow-hidden">
    <div class="px-6 py-4 border-b border-borderline flex items-center justify-between">
        <h3 class="font-bold text-base text-forest">Recent tenant workspaces</h3>
        <a href="{{ route('admin.organizations') }}" class="text-xs font-semibold text-forest hover:underline">View all &rsaquo;</a>
    </div>
    <table class="w-full text-left border-collapse text-sm">
        <thead>
            <tr class="border-b border-borderline text-[11px] font-semibold tracking-wider text-slate-400 uppercase bg-canvas/50">
                <th class="px-6 py-3.5">Code</th>
                <th class="px-6 py-3.5">Organization</th>
                <th class="px-6 py-3.5">Industry</th>
                <th class="px-6 py-3.5">Users</th>
                <th class="px-6 py-3.5">Isolation</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-borderline">
            @foreach($recentOrgs as $o)
            <tr>
                <td class="px-6 py-4 font-semibold text-forest">{{ $o->code }}</td>
                <td class="px-6 py-4">{{ $o->name }}</td>
                <td class="px-6 py-4 text-slate-600">{{ $o->industry }}</td>
                <td class="px-6 py-4">{{ $o->users_count }}</td>
                <td class="px-6 py-4"><span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#DCFCE7] text-[#15803D]">Isolated</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
