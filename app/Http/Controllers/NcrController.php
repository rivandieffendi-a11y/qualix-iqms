<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, DefectType, Inspection, Ncr, Product, User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NcrController extends Controller
{
    public function index(Request $r)
    {
        $q = Ncr::with(['product', 'capa.pic', 'creator'])->latest('id');
        if ($r->status) {
            $q->where('status', $r->status);
        }
        if ($r->severity) {
            $q->where('severity', $r->severity);
        }
        if ($t = $r->q) {
            $q->where(fn($w) => $w->where('code', 'like', "%$t%")->orWhere('lot', 'like', "%$t%")->orWhere('defect_type', 'like', "%$t%"));
        }

        $rows = $q->get();
        $openNcr = $r->open ? Ncr::with(['product', 'capa.pic'])->find($r->open) : null;
        $timeline = $openNcr
            ? ActivityLog::with('user')->where('model_type', 'Ncr')->where('model_id', $openNcr->id)->latest('changed_at')->get()
            : collect();

        $orgId = auth()->user()->organization_id;
        $defectTypes = DefectType::withoutGlobalScope('organization')
            ->where(fn($w) => $w->where('organization_id', $orgId)->orWhereNull('organization_id'))
            ->orderBy('name')
            ->get()
            ->unique('name')
            ->values();

        if ($defectTypes->isEmpty()) {
            $defectTypes = collect([
                (object) ['name' => 'Jahitan Loncat (Skip Stitch)', 'default_severity' => 'Major'],
                (object) ['name' => 'Noda Minyak Mesin', 'default_severity' => 'Minor'],
                (object) ['name' => 'Ukuran Melenceng (Out of Spec)', 'default_severity' => 'Major'],
                (object) ['name' => 'Kancing / Resleting Rusak', 'default_severity' => 'Minor'],
                (object) ['name' => 'Serat Kain Cacat', 'default_severity' => 'Major'],
            ]);
        }

        return view('ncr.index', [
            'rows' => $rows,
            'products' => Product::orderBy('sku')->get(),
            'defectTypes' => $defectTypes,
            'from' => $r->from ? Inspection::find($r->from) : null,
            'openNcr' => $openNcr,
            'timeline' => $timeline,
            'pics' => User::where('organization_id', $orgId)->whereIn('role', ['sv', 'mm', 'qc'])->where('is_active', true)->get(),
            'f' => $r->only('q', 'status', 'severity'),
        ]);
    }

    public function store(Request $r)
    {
        $orgId = auth()->user()->organization_id;
        $d = $r->validate([
            'inspection_id' => ['nullable', Rule::exists('inspections', 'id')->where('organization_id', $orgId)],
            'product_id' => ['required', Rule::exists('products', 'id')->where('organization_id', $orgId)],
            'lot' => 'required|string|max:40',
            'defect_type' => 'required|string|max:120',
            'qty' => 'required|integer|min:1',
            'severity' => 'required|in:Minor,Major',
            'disposition' => 'required|in:Rework,Scrap,Conditional Acceptance',
            'description' => 'nullable|string|max:1000',
            'photo' => 'nullable|image|max:4096',
        ]);

        $path = $r->file('photo') ? $r->file('photo')->store('ncr_photos', 'public') : null;
        unset($d['photo']);

        $code = 'NCR-' . now()->year . '-' . str_pad(Ncr::withoutGlobalScopes()->withTrashed()->count() + 1, 3, '0', STR_PAD_LEFT);

        $ncr = Ncr::create($d + [
            'code' => $code,
            'photo_path' => $path,
            'status' => 'Open',
            'created_by' => auth()->id(),
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'model_type' => 'Ncr',
            'model_id' => $ncr->id,
            'old_status' => null,
            'new_status' => 'Open',
            'action' => 'Created ' . $ncr->code . ' (' . $ncr->severity . ')',
            'changed_at' => now(),
        ]);

        return redirect()->route('ncr.index', ['open' => $ncr->id])->with('ok', $ncr->code . ' created.');
    }

    public function start(Ncr $ncr)
    {
        abort_unless($ncr->status === 'Open', 422);
        $old = $ncr->status;
        $ncr->update(['status' => 'In Progress']);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'model_type' => 'Ncr',
            'model_id' => $ncr->id,
            'old_status' => $old,
            'new_status' => 'In Progress',
            'action' => 'Started production handling on ' . $ncr->code,
            'changed_at' => now(),
        ]);

        return redirect()->route('ncr.index', ['open' => $ncr->id])->with('ok', $ncr->code . ' moved to In Progress.');
    }

    public function close(Ncr $ncr)
    {
        abort_if($ncr->capa || $ncr->severity === 'Major', 422, 'Major NCRs or NCRs with CAPA must be closed via CAPA verification.');
        $old = $ncr->status;
        $ncr->update(['status' => 'Closed']);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'model_type' => 'Ncr',
            'model_id' => $ncr->id,
            'old_status' => $old,
            'new_status' => 'Closed',
            'action' => 'Closed ' . $ncr->code,
            'changed_at' => now(),
        ]);

        return redirect()->route('ncr.index', ['open' => $ncr->id])->with('ok', $ncr->code . ' closed.');
    }
}
