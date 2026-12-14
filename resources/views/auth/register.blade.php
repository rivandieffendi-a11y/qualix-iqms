@extends('layouts.app')
@section('title', 'Create Workspace')
@section('content')
<div class="min-h-screen flex">
    {{-- Left Forest Panel --}}
    <div class="hidden lg:flex lg:w-1/2 bg-forest text-white p-12 flex-col justify-between">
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
            <div class="text-[11px] tracking-[0.15em] text-slate-400 font-semibold uppercase mb-1">ORGANIZATION ONBOARDING</div>
            <h2 class="text-2xl font-bold text-forest mb-1">Create your workspace</h2>
            <p class="text-sm text-slate-500 mb-5">Configure an isolated quality workspace for your organization.</p>

            @if($errors->any())
                <div class="mb-4 px-3.5 py-2.5 rounded-xl bg-[#FEE2E2] text-[#B91C1C] text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="post" action="{{ route('register') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Organization Name</label>
                    <input type="text" name="organization_name" value="{{ old('organization_name') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm focus:outline-none focus:border-forest">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Industry Sector</label>
                    <select name="industry" class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm bg-white focus:outline-none focus:border-forest">
                        <option value="Garment & Apparel" selected>Garment &amp; Apparel</option>
                        <option value="Textile & Batik">Textile &amp; Batik</option>
                        <option value="Precision Manufacturing">Precision Manufacturing</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Owner Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm focus:outline-none focus:border-forest">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Work Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm focus:outline-none focus:border-forest">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-forest mb-1">Password</label>
                    <input type="password" name="password" required class="w-full px-3.5 py-2.5 rounded-xl border border-borderline text-sm focus:outline-none focus:border-forest">
                </div>

                <div class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-forest-soft text-forest text-xs">
                    <i data-lucide="shield-check" class="w-4 h-4 shrink-0"></i>
                    <span>Default thresholds: Incoming 3.0%, In-Process 2.5%, and Final 1.0%.</span>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-forest text-white font-semibold text-sm hover:bg-forest-hover transition">
                    Create Workspace &nbsp;&rsaquo;
                </button>
            </form>

            <div class="mt-5 text-center text-xs text-slate-500">
                Already have a workspace? <a href="{{ route('login') }}" class="font-semibold text-forest hover:underline">Sign in</a>
            </div>
        </div>
    </div>
</div>
@endsection
