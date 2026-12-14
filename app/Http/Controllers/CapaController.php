<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, Capa, Ncr, User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CapaController extends Controller
{
    public function index(Request $r)
    {
        $rows = Capa::with(['ncr.product', 'pic', 'verifier'])->latest('id')->get();
        $awaitingNcrs = Ncr::where('severity', 'Major')->doesntHave('capa')->where('status', '!=', 'Closed')->get();
        $selectableNcrs = Ncr::doesntHave('capa')->where('status', '!=', 'Closed')->orderByDesc('id')->get();
        $pics = User::where('organization_id', auth()->user()->organization_id)->whereIn('role', ['sv', 'mm', 'qc', 'ow'])->where('is_active', true)->get();

        $openCapa = $r->open ? Capa::with(['ncr', 'pic', 'verifier'])->find($r->open) : null;
        $timeline = $openCapa
            ? ActivityLog::with('user')->where('model_type', 'Capa')->where('model_id', $openCapa->id)->latest('changed_at')->get()
            : collect();

        return view('capa.index', [
            'rows' => $rows,
            'awaitingNcrs' => $awaitingNcrs,
            'selectableNcrs' => $selectableNcrs,
            'pics' => $pics,
            'openCapa' => $openCapa,
            'timeline' => $timeline,
        ]);
    }

    public function store(Request $r)
    {
        $orgId = auth()->user()->organization_id;
        $d = $r->validate([
            'ncr_id' => ['required', Rule::exists('ncrs', 'id')->where('organization_id', $orgId)],
            'why' => 'required|array|size:5',
            'why.*' => 'required|string|max:250',
            'corrective' => 'required|string|max:1000',
            'preventive' => 'required|string|max:1000',
            'pic_id' => ['required', Rule::exists('users', 'id')->where('organization_id', $orgId)],
            'due_date' => 'required|date',
        ]);

        $ncr = Ncr::findOrFail($d['ncr_id']);
        abort_if($ncr->capa, 422, 'This NCR already has an assigned CAPA.');

        $code = 'CAPA-' . now()->year . '-' . str_pad(Capa::withoutGlobalScopes()->withTrashed()->count() + 1, 3, '0', STR_PAD_LEFT);
        $capa = Capa::create($d + ['code' => $code, 'status' => 'Open']);

        if ($ncr->status === 'Open') {
            $ncr->update(['status' => 'In Progress']);
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'model_type' => 'Capa',
            'model_id' => $capa->id,
            'old_status' => null,
            'new_status' => 'Open',
            'action' => 'Created ' . $capa->code . ' for ' . $ncr->code,
            'changed_at' => now(),
        ]);

        return redirect()->route('capa.index', ['open' => $capa->id])->with('ok', $capa->code . ' created.');
    }

    public function progress(Capa $capa)
    {
        abort_unless($capa->status === 'Open', 422);
        $capa->update(['status' => 'In Progress']);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'model_type' => 'Capa',
            'model_id' => $capa->id,
            'old_status' => 'Open',
            'new_status' => 'In Progress',
            'action' => 'Started execution on ' . $capa->code,
            'changed_at' => now(),
        ]);

        return redirect()->route('capa.index', ['open' => $capa->id])->with('ok', $capa->code . ' moved to In Progress.');
    }

    public function verify(Capa $capa)
    {
        abort_unless($capa->status === 'In Progress', 422, 'CAPA must be In Progress before verification.');
        $capa->update([
            'status' => 'Closed',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        if ($capa->ncr && $capa->ncr->status !== 'Closed') {
            $oldNcr = $capa->ncr->status;
            $capa->ncr->update(['status' => 'Closed']);

            ActivityLog::create([
                'user_id' => auth()->id(),
                'model_type' => 'Ncr',
                'model_id' => $capa->ncr->id,
                'old_status' => $oldNcr,
                'new_status' => 'Closed',
                'action' => 'Auto-closed via CAPA ' . $capa->code . ' verification',
                'changed_at' => now(),
            ]);
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'model_type' => 'Capa',
            'model_id' => $capa->id,
            'old_status' => 'In Progress',
            'new_status' => 'Closed',
            'action' => 'Verified and closed ' . $capa->code,
            'changed_at' => now(),
        ]);

        return redirect()->route('capa.index', ['open' => $capa->id])->with('ok', $capa->code . ' verified & closed.');
    }
}
