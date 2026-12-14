@extends('layouts.app')
@section('title', 'Sign in')
@section('content')
<div class="min-h-screen flex">
    {{-- Left Forest Panel --}}
    <div class="hidden lg:flex lg:w-1/2 bg-forest text-white p-12 flex-col justify-between relative overflow-hidden">
        <div>
            <div class="flex items-center gap-3 mb-16">
                <div class="w-11 h-11 rounded-xl bg-terracotta flex items-center justify-center">
                    <i data-lucide="sparkles" class="w-6 h-6 text-white"></i>
                </div>
                <div>
                    <div class="font-bold text-xl leading-tight">Qualix</div>
                    <div class="text-[11px] tracking-[0.18em] text-white/60">IQMS PLATFORM</div>
                </div>
            </div>

            <div class="text-xs tracking-[0.16em] text-white/60 font-semibold mb-4">INTEGRATED QUALITY MANAGEMENT</div>
            <h1 class="text-4xl font-bold leading-tight mb-6 max-w-xl">
                ISO 9001 Quality Management &amp; Real-Time COPQ Control for Garment Manufacturing
            </h1>
            <p class="text-white/75 text-base max-w-lg leading-relaxed">
                Connect inspections, non-conformance control, corrective action, controlled information, audits, and financial quality performance.
            </p>
        </div>

        <div class="grid grid-cols-3 gap-4 mt-12">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                <i data-lucide="trending-up" class="w-4 h-4 text-white/75 mb-3"></i>
                <div class="text-xs font-semibold">First Time Through Analytics</div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                <i data-lucide="target" class="w-4 h-4 text-white/75 mb-3"></i>
                <div class="text-xs font-semibold">Closed-Loop 5-Why CAPA</div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                <i data-lucide="shield-check" class="w-4 h-4 text-white/75 mb-3"></i>
                <div class="text-xs font-semibold">Multi-Tenant Organization Isolation</div>
            </div>
        </div>
    </div>

    {{-- Right Canvas Panel --}}
    <div class="flex-1 bg-canvas flex items-center justify-center p-6">
        <div class="bg-white rounded-3xl border border-borderline shadow-sm p-8 w-full max-w-md">
            <div class="text-[11px] tracking-[0.15em] text-slate-400 font-semibold uppercase mb-1">SECURE WORKSPACE ACCESS</div>
            <h2 class="text-2xl font-bold text-forest mb-1">Sign in to Qualix</h2>
            <p class="text-sm text-slate-500 mb-6">Access your organization's quality management workspace.</p>

            @if($errors->any())
                <div class="mb-4 px-3.5 py-2.5 rounded-xl bg-[#FEE2E2] text-[#B91C1C] text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="post" action="{{ url('/login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm focus:outline-none focus:border-forest">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1.5">Password</label>
                    <div class="relative">
                        <input id="loginPassword" type="password" name="password" required class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm pr-10 focus:outline-none focus:border-forest">
                        <button type="button" onclick="togglePwd('loginPassword')" class="absolute right-3 top-2.5 text-slate-400 hover:text-forest">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-borderline">
                        <span>Remember me</span>
                    </label>
                    <button type="button" onclick="openModal('forgotModal')" class="font-semibold text-forest hover:underline">Forgot password?</button>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-forest text-white font-semibold text-sm hover:bg-forest-hover transition">
                    Sign in &nbsp;&rsaquo;
                </button>
            </form>

            <div class="mt-6 text-center text-xs text-slate-500">
                New organization? <a href="{{ route('register') }}" class="font-semibold text-forest hover:underline">Create workspace</a>
            </div>
        </div>
    </div>
</div>

{{-- Forgot Password Modal --}}
<div id="forgotModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-borderline w-full max-w-sm p-6 shadow-xl">
        <div class="flex justify-between items-center mb-3">
            <h3 class="font-bold text-base text-forest">Password Reset</h3>
            <button onclick="closeModal('forgotModal')" class="text-slate-400 hover:text-forest"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <p class="text-xs text-slate-600 leading-relaxed mb-4">
            Please contact your Organization Owner or System Administrator (<code>admin@qualix.io</code>) to reset your password or reactivate your account.
        </p>
        <button onclick="closeModal('forgotModal')" class="w-full py-2 rounded-xl bg-forest text-white text-xs font-semibold">Close</button>
    </div>
</div>

<script>
    function togglePwd(id) {
        const el = document.getElementById(id);
        el.type = el.type === 'password' ? 'text' : 'password';
    }
</script>
@endsection
