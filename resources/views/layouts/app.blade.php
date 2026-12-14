<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Overview') — Qualix IQMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['DM Sans', 'system-ui', 'sans-serif'] },
                    colors: {
                        forest: { DEFAULT: '#0F2922', hover: '#16382F', soft: '#EEF3F1' },
                        canvas: '#F8F9F7',
                        borderline: '#E6E8E5',
                        terracotta: '#E06D4B',
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'DM Sans', system-ui, sans-serif; background-color: #F8F9F7; color: #0F2922; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="min-h-screen antialiased">
@php
    $u = auth()->user();
    $org = $u?->organization;
    $inspCount = $u && $u->role !== 'admin' ? \App\Models\Inspection::count() : 0;
    $ncrCount = $u && $u->role !== 'admin' ? \App\Models\Ncr::where('status', '!=', 'Closed')->count() : 0;
    $notifs = $u && $u->role !== 'admin' ? \App\Models\Notification::latest('id')->take(5)->get() : collect();
    $unreadCount = $notifs->where('is_read', false)->count();
    $canSwitch = $u && in_array($u->role, ['admin', 'ow'], true);
    $switchUsers = collect();
    if ($canSwitch) {
        $switchUsers = $u->role === 'admin'
            ? \App\Models\User::with('organization')->where('is_active', true)->orderBy('organization_id')->orderBy('role')->get()
            : \App\Models\User::where('organization_id', $u->organization_id)->where('role', '!=', 'admin')->where('is_active', true)->orderBy('role')->get();
    }
@endphp

@auth
<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside class="w-64 bg-forest text-white flex flex-col justify-between shrink-0 no-print sticky top-0 h-screen">
        <div class="p-5">
            {{-- Brand --}}
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-terracotta flex items-center justify-center shadow-sm">
                    <i data-lucide="sparkles" class="w-5 h-5 text-white"></i>
                </div>
                <div>
                    <div class="font-bold text-lg leading-tight tracking-tight">Qualix</div>
                    <div class="text-[10px] tracking-[0.16em] text-white/60 font-medium">IQMS PLATFORM</div>
                </div>
            </a>

            {{-- Workspace Badge --}}
            <div class="rounded-xl border border-white/10 bg-white/5 px-3 py-2.5 flex items-center gap-3 mb-6">
                @if($u->role === 'admin')
                    <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
                        <i data-lucide="shield-check" class="w-4 h-4 text-white"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-semibold truncate">Platform Governance</div>
                        <div class="text-xs text-white/60 truncate">Cross-tenant administration</div>
                    </div>
                @else
                    <div class="w-9 h-9 rounded-lg bg-white text-forest font-bold text-xs flex items-center justify-center shrink-0">
                        {{ $org?->monogram ?? 'QX' }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-semibold truncate">{{ $org?->name ?? 'Organization' }}</div>
                        <div class="text-xs text-white/60 truncate">Organization workspace</div>
                    </div>
                @endif
            </div>

            {{-- Navigation --}}
            <div class="text-[11px] font-semibold tracking-[0.12em] text-white/45 uppercase px-2 mb-2">
                {{ $u->role === 'admin' ? 'GOVERNANCE' : 'WORKSPACE' }}
            </div>
            <nav class="space-y-1">
                @php
                    $navItem = function(string $route, string $label, string $icon, ?int $badge = null, string $match = null) {
                        $active = request()->routeIs($match ?? $route);
                        $cls = $active
                            ? 'bg-white text-forest font-semibold shadow-sm'
                            : 'text-white/80 hover:bg-forest-hover hover:text-white';
                        return ['url' => route($route), 'label' => $label, 'icon' => $icon, 'badge' => $badge, 'cls' => $cls];
                    };

                    $items = [$navItem('dashboard', 'Overview', 'layout-grid')];

                    if ($u->role === 'admin') {
                        $items[] = $navItem('admin.organizations', 'Organizations', 'building-2');
                        $items[] = $navItem('admin.users', 'Platform Users', 'users');
                        $items[] = $navItem('admin.master', 'Master Data', 'box');
                    } elseif ($u->role === 'qc') {
                        $items[] = $navItem('inspections.index', 'Inspections', 'clipboard-check', $inspCount, 'inspections.*');
                        $items[] = $navItem('ncr.index', 'Non-conformances', 'alert-triangle', $ncrCount, 'ncr.*');
                        $items[] = $navItem('documents.index', 'Documents', 'file-text', null, 'documents.*');
                        $items[] = $navItem('audits.index', 'Internal audits', 'shield-check', null, 'audits.*');
                    } elseif ($u->role === 'sv') {
                        $items[] = $navItem('ncr.index', 'Non-conformances', 'alert-triangle', $ncrCount, 'ncr.*');
                        $items[] = $navItem('capa.index', 'CAPA', 'target', null, 'capa.*');
                        $items[] = $navItem('documents.index', 'Documents', 'file-text', null, 'documents.*');
                        $items[] = $navItem('audits.index', 'Internal audits', 'shield-check', null, 'audits.*');
                    } elseif ($u->role === 'mm') {
                        $items[] = $navItem('inspections.index', 'Inspections', 'clipboard-check', $inspCount, 'inspections.*');
                        $items[] = $navItem('ncr.index', 'Non-conformances', 'alert-triangle', $ncrCount, 'ncr.*');
                        $items[] = $navItem('capa.index', 'CAPA', 'target', null, 'capa.*');
                        $items[] = $navItem('documents.index', 'Documents', 'file-text', null, 'documents.*');
                        $items[] = $navItem('audits.index', 'Internal audits', 'shield-check', null, 'audits.*');
                        $items[] = $navItem('reports.index', 'Reports', 'bar-chart-2', null, 'reports.*');
                    } elseif ($u->role === 'ow') {
                        $items[] = $navItem('audits.index', 'Internal audits', 'shield-check', null, 'audits.*');
                        $items[] = $navItem('reports.index', 'Reports', 'bar-chart-2', null, 'reports.*');
                        $items[] = $navItem('team.index', 'Team & roles', 'users', null, 'team.*');
                        $items[] = $navItem('settings.index', 'Settings', 'settings', null, 'settings.*');
                    }
                @endphp

                @foreach($items as $item)
                    <a href="{{ $item['url'] }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm transition {{ $item['cls'] }}">
                        <span class="flex items-center gap-3">
                            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
                            <span>{{ $item['label'] }}</span>
                        </span>
                        @if($item['badge'])
                            <span class="px-2 py-0.5 text-xs rounded-full bg-white/15 {{ request()->routeIs('*') ? '' : '' }}">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </div>

        {{-- Bottom User Profile --}}
        <div class="p-4 border-t border-white/10">
            <button type="button" onclick="openModal('accountModal')" class="w-full flex items-center justify-between px-2 py-2 rounded-xl hover:bg-forest-hover transition text-left">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-[#E8B89A] text-forest font-bold text-xs flex items-center justify-center shrink-0">
                        {{ $u->initials }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-semibold truncate">{{ $u->name }}</div>
                        <div class="text-xs text-white/60 truncate">{{ $u->role_label }}</div>
                    </div>
                </div>
                <i data-lucide="more-horizontal" class="w-4 h-4 text-white/60 shrink-0"></i>
            </button>
        </div>
    </aside>

    {{-- Main Area --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Topbar --}}
        <header class="bg-canvas border-b border-borderline px-8 py-4 flex items-center justify-between no-print">
            <div>
                <h1 class="text-base font-bold text-forest leading-tight">@yield('topbar_title', 'Overview')</h1>
                <p class="text-xs text-slate-500">{{ $org ? $org->name : 'Platform Governance' }} · {{ $u->role_label }}</p>
            </div>
            <div class="flex items-center gap-3">
                <button type="button" onclick="openSearchModal()" class="flex items-center justify-between gap-8 px-3.5 py-2 bg-white border border-borderline rounded-xl text-xs text-slate-400 hover:border-slate-300 transition w-60">
                    <span class="flex items-center gap-2">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i>
                        <span>Search anything...</span>
                    </span>
                    <kbd class="px-1.5 py-0.5 text-[10px] border border-borderline rounded text-slate-400">⌘K</kbd>
                </button>

                <div class="relative">
                    <button type="button" onclick="toggleNotifications()" class="w-10 h-10 bg-white border border-borderline rounded-xl flex items-center justify-center hover:border-slate-300 transition relative">
                        <i data-lucide="bell" class="w-4 h-4 text-forest"></i>
                        @if($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-terracotta text-white text-[10px] font-bold flex items-center justify-center">{{ $unreadCount }}</span>
                        @endif
                    </button>

                    {{-- Notification Popover --}}
                    <div id="notifPopover" class="hidden absolute right-0 mt-2 w-80 bg-white border border-borderline rounded-2xl shadow-xl p-4 z-50">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <div class="text-sm font-bold text-forest">{{ $u->role_label }} notifications</div>
                                <div class="text-xs text-slate-400">{{ $unreadCount }} unread alerts</div>
                            </div>
                            <form method="post" action="{{ route('notifications.read') }}">
                                @csrf
                                <button class="text-xs font-semibold text-forest hover:underline">Mark all as read</button>
                            </form>
                        </div>
                        <div class="space-y-2.5">
                            @forelse($notifs as $n)
                                <a href="{{ $n->link ?? '#' }}" class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-canvas transition">
                                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                                        <i data-lucide="{{ $n->icon }}" class="w-4 h-4"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-xs font-semibold text-forest">{{ $n->title }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $n->created_at->diffForHumans() }}</div>
                                    </div>
                                    @if(!$n->is_read)
                                        <span class="w-2 h-2 rounded-full bg-terracotta mt-1.5 shrink-0"></span>
                                    @endif
                                </a>
                            @empty
                                <p class="text-xs text-slate-400 py-2">No notifications.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 px-8 py-6">
            @if(session('ok'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-[#DCFCE7] border border-emerald-200 text-[#15803D] text-sm font-medium flex items-center justify-between no-print">
                    <span class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4"></i> {{ session('ok') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-xs opacity-70 hover:opacity-100">✕</button>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-5 px-4 py-3 rounded-xl bg-[#FEE2E2] border border-red-200 text-[#B91C1C] text-sm no-print">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

{{-- Account Modal --}}
<div id="accountModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4 no-print">
    <div class="bg-white rounded-2xl border border-borderline w-full max-w-md shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-borderline flex items-center justify-between">
            <div>
                <h3 class="font-bold text-base text-forest">Account</h3>
                <p class="text-xs text-slate-500">Profile, organization access, and session controls</p>
            </div>
            <button onclick="closeModal('accountModal')" class="text-slate-400 hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-center justify-between p-4 rounded-xl border border-borderline bg-canvas">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full bg-[#E8B89A] text-forest font-bold flex items-center justify-center">
                        {{ $u->initials }}
                    </div>
                    <div>
                        <div class="font-bold text-sm text-forest">{{ $u->name }}</div>
                        <div class="text-xs text-slate-500">{{ $u->email }}</div>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#DBEAFE] text-[#1D4ED8]">{{ $u->role_label }}</span>
            </div>

            @if($canSwitch)
            <form method="post" action="{{ route('switch.account') }}" class="p-3 rounded-xl border border-borderline">
                @csrf
                <label class="block text-xs font-semibold text-forest mb-2 flex items-center gap-2">
                    <i data-lucide="users" class="w-4 h-4"></i> Switch Account / Role
                </label>
                <div class="flex gap-2 items-center">
                    <select name="user_id" class="flex-1 min-w-0 w-full text-xs border border-borderline rounded-lg px-2.5 py-2 bg-white truncate">
                        @foreach($switchUsers as $su)
                            <option value="{{ $su->id }}" {{ $su->id === $u->id ? 'selected' : '' }}>
                                {{ $su->name }} — {{ $su->role_label }}{{ $u->role === 'admin' && $su->organization ? ' (' . $su->organization->name . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="shrink-0 px-3.5 py-2 rounded-lg bg-forest text-white text-xs font-semibold hover:bg-forest-hover">Switch</button>
                </div>
            </form>
            @endif

            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FEF2F2] text-[#B91C1C] font-semibold text-sm hover:bg-[#FEE2E2] transition flex items-center justify-center gap-2">
                    <i data-lucide="log-out" class="w-4 h-4"></i> Sign out
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Search Modal --}}
<div id="searchModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-start justify-center pt-24 p-4 no-print">
    <div class="bg-white rounded-2xl border border-borderline w-full max-w-lg shadow-2xl p-5">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="font-bold text-base text-forest">Search Qualix</h3>
                <p class="text-xs text-slate-500">Find inspections, NCRs, CAPAs, documents, and audits</p>
            </div>
            <button onclick="closeModal('searchModal')" class="text-slate-400 hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <div class="relative mb-4">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
            <input id="globalSearchInput" type="text" placeholder="Type code or keyword..." class="w-full pl-10 pr-4 py-2.5 border border-borderline rounded-xl text-sm focus:outline-none focus:border-forest">
        </div>
        <div id="globalSearchResults" class="space-y-1 max-h-64 overflow-y-auto"></div>
    </div>
</div>

{{-- Help Modal --}}
<div id="helpModal" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4 no-print">
    <div class="bg-white rounded-2xl border border-borderline w-full max-w-md shadow-2xl p-6">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-bold text-base text-forest">Qualix IQMS Help</h3>
            <button onclick="closeModal('helpModal')" class="text-slate-400 hover:text-forest"><i data-lucide="x" class="w-5 h-5"></i></button>
        </div>
        <div class="text-xs text-slate-600 space-y-2 leading-relaxed">
            <p><strong>1. Inspection → NCR:</strong> Failed inspections automatically prompt NCR creation with defect classification and disposition.</p>
            <p><strong>2. NCR → 5-Why CAPA:</strong> Major NCRs require a 5-Why CAPA. Verifying and closing a CAPA automatically closes its linked NCR.</p>
            <p><strong>3. Document Control:</strong> Uploading an existing document code increments its revision. Approving archives the previous active version.</p>
            <p><strong>4. COPQ Formula:</strong> Estimated COPQ sums <code>qty × unit_price</code> for Rework &amp; Scrap NCRs.</p>
        </div>
    </div>
</div>
@else
    @yield('content')
@endauth

{{-- Single Floating Help Button --}}
<button type="button" onclick="openModal('helpModal')" title="Help" class="fixed bottom-6 right-6 w-11 h-11 rounded-full bg-forest text-white shadow-lg flex items-center justify-center hover:bg-forest-hover transition z-40 no-print font-bold text-lg">?</button>

<script>
    lucide.createIcons();

    function openModal(id) { document.getElementById(id)?.classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id)?.classList.add('hidden'); }
    function toggleNotifications() { document.getElementById('notifPopover')?.classList.toggle('hidden'); }

    function openSearchModal() {
        openModal('searchModal');
        const inp = document.getElementById('globalSearchInput');
        if (inp) { inp.focus(); loadSearch(''); }
    }

    async function loadSearch(q) {
        const box = document.getElementById('globalSearchResults');
        if (!box) return;
        const res = await fetch(`{{ route('global.search') }}?q=${encodeURIComponent(q)}`);
        const items = await res.json();
        box.innerHTML = items.length ? items.map(it => `
            <a href="${it.url}" class="flex items-center justify-between p-2.5 rounded-xl hover:bg-canvas transition">
                <div>
                    <div class="text-sm font-semibold text-forest">${it.code}</div>
                    <div class="text-xs text-slate-500">${it.meta}</div>
                </div>
                <span class="text-slate-400 text-xs">›</span>
            </a>
        `).join('') : '<div class="text-xs text-slate-400 py-4 text-center">No matching records.</div>';
    }

    document.getElementById('globalSearchInput')?.addEventListener('input', (e) => loadSearch(e.target.value));
    document.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            openSearchModal();
        }
    });
</script>
@stack('scripts')
</body>
</html>
