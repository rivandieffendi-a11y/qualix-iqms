<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, Capa, Document, Inspection, InternalAudit, Ncr, Notification, Organization, Product, User};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public static function computeKpi(?int $productId = null): array
    {
        $inspQuery = Inspection::when($productId, fn($q) => $q->where('product_id', $productId));
        $totalSample = (clone $inspQuery)->sum('sample_qty');
        $totalDefect = (clone $inspQuery)->sum('defect_qty');
        $totalInsp = (clone $inspQuery)->count();
        $passedInsp = (clone $inspQuery)->where('passed', true)->count();

        $ncrs = Ncr::with('product')
            ->when($productId, fn($q) => $q->where('product_id', $productId))
            ->get();

        $copqNcrs = $ncrs->whereIn('disposition', ['Rework', 'Scrap']);
        $copq = $copqNcrs->sum(fn($x) => $x->qty * ($x->product->unit_price ?? 0));

        $capas = Capa::all();
        $capaClosed = $capas->where('status', 'Closed')->count();
        $capaClosureRate = $capas->count() ? ($capaClosed / $capas->count() * 100) : 0;

        $trendRows = (clone $inspQuery)->orderBy('inspected_at')->get();
        $trend = $trendRows->map(fn($i) => [
            'd' => $i->inspected_at->format('d M'),
            'dr' => $i->sample_qty ? round($i->defect_qty / $i->sample_qty * 100, 2) : 0,
            'ftt' => $i->sample_qty ? round(($i->sample_qty - $i->defect_qty) / $i->sample_qty * 100, 2) : 100,
        ])->values();

        $pareto = $ncrs->groupBy('defect_type')->map->sum('qty')->sortDesc();

        return [
            'dr' => $totalSample ? round($totalDefect / $totalSample * 100, 2) : 0,
            'ftt' => $totalInsp ? round($passedInsp / $totalInsp * 100, 1) : 100,
            'rework' => $ncrs->where('disposition', 'Rework')->sum('qty'),
            'scrap' => $ncrs->where('disposition', 'Scrap')->sum('qty'),
            'cost' => $copq,
            'open_ncrs' => $ncrs->where('status', '!=', 'Closed')->count(),
            'capa_closure' => round($capaClosureRate, 1),
            'copq_ncrs' => $copqNcrs,
            'pareto' => $pareto,
            'trend' => $trend,
        ];
    }

    public function index()
    {
        $u = auth()->user();

        if ($u->role === 'admin') {
            return view('admin.overview', [
                'orgsCount' => Organization::count(),
                'usersCount' => User::count(),
                'activeUsersCount' => User::where('is_active', true)->count(),
                'masterProductsCount' => Product::whereNull('organization_id')->count(),
                'recentOrgs' => Organization::withCount('users')->latest('id')->take(5)->get(),
            ]);
        }

        $kpi = self::computeKpi();

        return view('dashboard', [
            'kpi' => $kpi,
            'majorNoCapa' => Ncr::where('severity', 'Major')->doesntHave('capa')->where('status', '!=', 'Closed')->count(),
            'overdueCapas' => Capa::where('status', '!=', 'Closed')->whereDate('due_date', '<', today())->count(),
            'logs' => ActivityLog::with('user')->latest('id')->take(6)->get(),
        ]);
    }

    public function search(Request $r)
    {
        $q = trim((string) $r->get('q', ''));
        $role = auth()->user()->role;
        $results = [];

        if ($role === 'admin') {
            $orgs = Organization::when($q, fn($w) => $w->where('name', 'like', "%$q%")->orWhere('code', 'like', "%$q%"))
                ->latest('id')->take(4)->get();
            foreach ($orgs as $o) {
                $results[] = [
                    'code' => $o->code,
                    'meta' => $o->name . ' · ' . $o->industry,
                    'url' => route('admin.organizations', ['q' => $o->code]),
                ];
            }

            $users = User::when($q, fn($w) => $w->where('name', 'like', "%$q%")->orWhere('email', 'like', "%$q%"))
                ->latest('id')->take(4)->get();
            foreach ($users as $usr) {
                $results[] = [
                    'code' => $usr->name,
                    'meta' => $usr->role_label . ' · ' . $usr->email,
                    'url' => route('admin.users', ['q' => $usr->email]),
                ];
            }

            return response()->json($results);
        }

        if (in_array($role, ['qc', 'mm'], true)) {
            $inspections = Inspection::when($q, fn($w) => $w->where('code', 'like', "%$q%")->orWhere('lot', 'like', "%$q%"))
                ->latest('id')->take(3)->get();
            foreach ($inspections as $i) {
                $results[] = [
                    'code' => $i->code,
                    'meta' => ($i->passed ? 'Passed' : 'Failed') . ' inspection · ' . $i->lot,
                    'url' => route('inspections.index'),
                ];
            }
        }

        if (in_array($role, ['qc', 'sv', 'mm'], true)) {
            $ncrs = Ncr::when($q, fn($w) => $w->where('code', 'like', "%$q%")->orWhere('defect_type', 'like', "%$q%"))
                ->latest('id')->take(3)->get();
            foreach ($ncrs as $n) {
                $results[] = [
                    'code' => $n->code,
                    'meta' => $n->severity . ' · ' . $n->defect_type,
                    'url' => route('ncr.index', ['open' => $n->id]),
                ];
            }
        }

        if (in_array($role, ['sv', 'mm'], true)) {
            $capas = Capa::when($q, fn($w) => $w->where('code', 'like', "%$q%"))
                ->latest('id')->take(3)->get();
            foreach ($capas as $c) {
                $results[] = [
                    'code' => $c->code,
                    'meta' => 'CAPA · ' . $c->status,
                    'url' => route('capa.index', ['open' => $c->id]),
                ];
            }
        }

        if (in_array($role, ['qc', 'sv', 'mm'], true)) {
            $docs = Document::when($q, fn($w) => $w->where('code', 'like', "%$q%")->orWhere('title', 'like', "%$q%"))
                ->latest('id')->take(3)->get();
            foreach ($docs as $d) {
                $results[] = [
                    'code' => $d->code,
                    'meta' => $d->status . ' · Rev ' . $d->revision,
                    'url' => route('documents.index'),
                ];
            }
        }

        $audits = InternalAudit::when($q, fn($w) => $w->where('code', 'like', "%$q%")->orWhere('area', 'like', "%$q%"))
            ->latest('id')->take(3)->get();
        foreach ($audits as $a) {
            $results[] = [
                'code' => $a->code,
                'meta' => 'Audit · ' . $a->area,
                'url' => route('audits.index', ['open' => $a->id]),
            ];
        }

        return response()->json($results);
    }

    public function markNotificationsRead()
    {
        Notification::where('is_read', false)->update(['is_read' => true]);
        return back();
    }
}
