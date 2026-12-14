@extends('layouts.app')
@section('title', 'Platform Users')
@section('topbar_title', 'Platform Users')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <div class="text-[11px] font-semibold tracking-[0.14em] text-slate-400 uppercase mb-1">IDENTITY &amp; ACCESS</div>
        <h2 class="text-3xl font-bold text-forest">Platform Users</h2>
        <p class="text-sm text-slate-500 mt-1">Manage accounts across all organizations. Deactivated users cannot sign in.</p>
    </div>
    <button type="button" onclick="openModal('newUserModal')" class="px-5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition">
        + Add User
    </button>
</div>

<div class="bg-white rounded-2xl border border-borderline overflow-hidden">
    <table class="w-full text-left border-collapse text-sm">
        <thead>
            <tr class="border-b border-borderline text-[11px] font-semibold tracking-wider text-slate-400 uppercase bg-canvas/50">
                <th class="px-6 py-3.5">User</th>
                <th class="px-6 py-3.5">Email</th>
                <th class="px-6 py-3.5">Role</th>
                <th class="px-6 py-3.5">Organization</th>
                <th class="px-6 py-3.5">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-borderline">
            @foreach($rows as $usr)
            <tr>
                <td class="px-6 py-4 font-semibold text-forest">{{ $usr->name }}</td>
                <td class="px-6 py-4 text-slate-600">{{ $usr->email }}</td>
                <td class="px-6 py-4"><span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#DBEAFE] text-[#1D4ED8]">{{ $usr->role_label }}</span></td>
                <td class="px-6 py-4 text-slate-600">{{ $usr->organization->name ?? 'Platform Global' }}</td>
                <td class="px-6 py-4">
                    @if($usr->id === auth()->id())
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#DCFCE7] text-[#15803D]">Active (You)</span>
                    @else
                        <form method="post" action="{{ route('admin.users.toggle', $usr) }}">
                            @csrf @method('PATCH')
                            <button class="px-3 py-1 rounded-full text-xs font-semibold {{ $usr->is_active ? 'bg-[#DCFCE7] text-[#15803D]' : 'bg-[#FEE2E2] text-[#B91C1C]' }}">
                                {{ $usr->is_active ? 'Active' : 'Deactivated' }}
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div id="newUserModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-borderline w-full max-w-md shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-borderline flex justify-between items-center">
            <h3 class="font-bold text-base text-forest">Create Platform User</h3>
            <button onclick="closeModal('newUserModal')" class="text-slate-400 hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <form method="post" action="{{ route('admin.users.store') }}" class="p-6 space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Full Name</label>
                <input name="name" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Email</label>
                <input type="email" name="email" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Role</label>
                    <select name="role" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm bg-white">
                        <option value="ow">SME Owner</option>
                        <option value="qc">QC Inspector</option>
                        <option value="sv">Supervisor</option>
                        <option value="mm">Quality Manager</option>
                        <option value="admin">Platform Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Organization</label>
                    <select name="organization_id" class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm bg-white">
                        <option value="">Global (Admin only)</option>
                        @foreach($orgs as $o)
                            <option value="{{ $o->id }}">{{ $o->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-forest mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-3 py-2.5 rounded-xl border border-borderline text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('newUserModal')" class="px-4 py-2 rounded-xl border border-borderline text-sm font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover">Create User</button>
            </div>
        </form>
    </div>
</div>
@endsection
