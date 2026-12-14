@extends('layouts.app')
@section('title', 'Team & roles')
@section('topbar_title', 'Team & roles')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">ACCESS CONTROL</div>
        <h2 class="text-3xl font-bold text-forest">Team &amp; roles</h2>
        <p class="text-sm text-slate-500 mt-1">Manage workspace members and ISO 9001 role permissions.</p>
    </div>
    <button type="button" onclick="openModal('inviteMemberModal')" class="px-5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition">
        + Add member
    </button>
</div>

{{-- Role Permission Matrix --}}
<div class="bg-white rounded-2xl border border-borderline overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-borderline">
        <h3 class="font-bold text-base text-forest">Role access matrix</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-borderline text-[11px] font-semibold tracking-wider text-slate-400 uppercase bg-canvas/50">
                    <th class="px-6 py-3">Module</th>
                    <th class="px-6 py-3">SME Owner</th>
                    <th class="px-6 py-3">Quality Manager</th>
                    <th class="px-6 py-3">Supervisor</th>
                    <th class="px-6 py-3">QC Inspector</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-borderline text-xs">
                <tr><td class="px-6 py-3 font-semibold text-forest">Inspections</td><td class="px-6 py-3 text-slate-500">Overview</td><td class="px-6 py-3 text-[#15803D]">✓ View</td><td class="px-6 py-3 text-slate-400">—</td><td class="px-6 py-3 text-[#15803D]">✓ Create</td></tr>
                <tr><td class="px-6 py-3 font-semibold text-forest">NCR &amp; CAPA</td><td class="px-6 py-3 text-slate-500">Overview</td><td class="px-6 py-3 text-[#15803D]">✓ Full</td><td class="px-6 py-3 text-[#1D4ED8]">Update</td><td class="px-6 py-3 text-[#1D4ED8]">Create NCR</td></tr>
                <tr><td class="px-6 py-3 font-semibold text-forest">Documents</td><td class="px-6 py-3 text-slate-500">Overview</td><td class="px-6 py-3 text-[#15803D]">✓ Approve</td><td class="px-6 py-3 text-slate-600">View</td><td class="px-6 py-3 text-slate-600">View</td></tr>
                <tr><td class="px-6 py-3 font-semibold text-forest">Reports</td><td class="px-6 py-3 text-[#15803D]">✓ Full</td><td class="px-6 py-3 text-[#15803D]">✓ Full</td><td class="px-6 py-3 text-slate-400">—</td><td class="px-6 py-3 text-slate-400">—</td></tr>
            </tbody>
        </table>
    </div>
</div>

{{-- Team Members --}}
<div class="bg-white rounded-2xl border border-borderline overflow-hidden">
    <div class="px-6 py-4 border-b border-borderline">
        <h3 class="font-bold text-base text-forest">Team members</h3>
        <p class="text-xs text-slate-400">{{ $rows->where('is_active', true)->count() }} active · {{ $rows->where('is_active', false)->count() }} inactive</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-borderline text-[11px] font-semibold tracking-wider text-slate-400 uppercase bg-canvas/50">
                    <th class="px-6 py-3.5">Member</th>
                    <th class="px-6 py-3.5">Email</th>
                    <th class="px-6 py-3.5">Role</th>
                    <th class="px-6 py-3.5">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-borderline text-sm">
                @foreach($rows as $m)
                    <tr>
                        <td class="px-6 py-4 flex items-center gap-3">
                            <span class="w-9 h-9 rounded-full bg-forest-soft text-forest font-bold text-xs flex items-center justify-center">{{ $m->initials }}</span>
                            <span class="font-semibold text-forest">{{ $m->name }}</span>
                        </td>
                        <td class="px-6 py-4 text-slate-600">{{ $m->email }}</td>
                        <td class="px-6 py-4"><span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#DBEAFE] text-[#1D4ED8]">{{ $m->role_label }}</span></td>
                        <td class="px-6 py-4">
                            @if($m->id === auth()->id())
                                <span class="text-xs font-semibold text-[#15803D]">Active (You)</span>
                            @else
                                <form method="post" action="{{ route('team.toggle', $m) }}">
                                    @csrf @method('PATCH')
                                    <button class="px-3 py-1 rounded-full text-xs font-semibold {{ $m->is_active ? 'bg-[#DCFCE7] text-[#15803D]' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $m->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="inviteMemberModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-borderline w-full max-w-md shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-borderline flex justify-between items-center">
            <h3 class="font-bold text-base text-forest">Add Team Member</h3>
            <button onclick="closeModal('inviteMemberModal')" class="text-slate-400 hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form method="post" action="{{ route('team.store') }}" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Full Name</label>
                <input name="name" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Work Email</label>
                <input type="email" name="email" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Role</label>
                <select name="role" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm bg-white">
                    <option value="qc">QC Inspector</option>
                    <option value="sv">Supervisor</option>
                    <option value="mm">Quality Manager</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Initial Password (optional, default Pass1234)</label>
                <input type="password" name="password" class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('inviteMemberModal')" class="px-4 py-2 rounded-xl border border-borderline text-sm font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover">Add Member</button>
            </div>
        </form>
    </div>
</div>
@endsection
