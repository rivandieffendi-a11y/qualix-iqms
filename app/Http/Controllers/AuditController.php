<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, AuditFinding, InternalAudit, Ncr, Product, User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuditController extends Controller
{
    public function index(Request $r)
    {
        $audits = InternalAudit::with(['auditor', 'findings'])->latest('audit_date')->latest('id')->get();
        $allFindings = AuditFinding::all();

        $openAudit = $r->open ? InternalAudit::with(['auditor', 'findings.ncr'])->find($r->open) : null;
        $auditors = User::where('organization_id', auth()->user()->organization_id)->whereIn('role', ['mm', 'sv', 'ow'])->where('is_active', true)->get();

        return view('audits.index', [
            'rows' => $audits,
            'openAudit' => $openAudit,
            'auditors' => $auditors,
            'products' => Product::orderBy('sku')->get(),
            'stats' => [
                'total' => $audits->count(),
                'conformities' => $allFindings->where('type', 'Conformity')->count(),
                'observations' => $allFindings->where('type', 'Observation')->count(),
                'non_conformities' => $allFindings->where('type', 'Non-Conformance')->count(),
            ],
        ]);
    }

    public function store(Request $r)
    {
        $orgId = auth()->user()->organization_id;
        $d = $r->validate([
            'audit_date' => 'required|date',
            'area' => 'required|string|max:120',
            'iso_clause' => 'required|string|max:40',
            'auditor_id' => ['required', Rule::exists('users', 'id')->where('organization_id', $orgId)],
            'summary' => 'nullable|string|max:500',
        ]);

        $code = 'AUD-' . now()->year . '-' . str_pad(InternalAudit::withoutGlobalScopes()->withTrashed()->count() + 1, 3, '0', STR_PAD_LEFT);
        $audit = InternalAudit::create($d + ['code' => $code, 'status' => 'Scheduled']);

        return redirect()->route('audits.index', ['open' => $audit->id])->with('ok', $audit->code . ' scheduled.');
    }

    public function storeFinding(Request $r, InternalAudit $audit)
    {
        $d = $r->validate([
            'type' => 'required|in:Conformity,Observation,Non-Conformance',
            'clause' => 'required|string|max:40',
            'description' => 'required|string|max:500',
        ]);

        AuditFinding::create($d + [
            'internal_audit_id' => $audit->id,
            'status' => $d['type'] === 'Conformity' ? 'Closed' : 'Open',
        ]);

        if ($audit->status === 'Scheduled') {
            $audit->update(['status' => 'Report Ready']);
        }

        return redirect()->route('audits.index', ['open' => $audit->id])->with('ok', 'Finding recorded.');
    }

    public function convertFindingToNcr(Request $r, AuditFinding $finding)
    {
        abort_if($finding->ncr_id, 422, 'Finding already converted to NCR.');
        $orgId = auth()->user()->organization_id;
        $d = $r->validate([
            'product_id' => ['required', Rule::exists('products', 'id')->where('organization_id', $orgId)],
            'qty' => 'required|integer|min:1',
            'disposition' => 'required|in:Rework,Scrap,Conditional Acceptance',
        ]);

        $code = 'NCR-' . now()->year . '-' . str_pad(Ncr::withoutGlobalScopes()->withTrashed()->count() + 1, 3, '0', STR_PAD_LEFT);
        $ncr = Ncr::create([
            'code' => $code,
            'product_id' => $d['product_id'],
            'lot' => 'AUDIT-' . $finding->clause,
            'defect_type' => 'Audit Finding: Clause ' . $finding->clause,
            'qty' => $d['qty'],
            'severity' => 'Major',
            'disposition' => $d['disposition'],
            'description' => $finding->description,
            'status' => 'Open',
            'created_by' => auth()->id(),
        ]);

        $finding->update(['ncr_id' => $ncr->id]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'model_type' => 'Ncr',
            'model_id' => $ncr->id,
            'new_status' => 'Open',
            'action' => 'Converted Audit Finding to ' . $ncr->code,
            'changed_at' => now(),
        ]);

        return redirect()->route('audits.index', ['open' => $finding->internal_audit_id])->with('ok', 'Converted finding to ' . $ncr->code . '.');
    }
}
