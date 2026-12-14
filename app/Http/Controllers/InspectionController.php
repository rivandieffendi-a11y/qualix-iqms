<?php

namespace App\Http\Controllers;

use App\Models\{AcceptanceCriterion, ActivityLog, Inspection, Organization, Product};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InspectionController extends Controller
{
    private function stageLimits(): array
    {
        $orgId = auth()->user()->organization_id;
        $org = $orgId ? Organization::find($orgId) : null;

        $defaults = [
            'incoming' => $org ? (float) $org->limit_incoming : 3.0,
            'in-process' => $org ? (float) $org->limit_inprocess : 2.5,
            'final' => $org ? (float) $org->limit_final : 1.0,
        ];

        $criteria = AcceptanceCriterion::all()->pluck('max_defect_rate', 'stage');
        foreach (['incoming', 'in-process', 'final'] as $st) {
            if (isset($criteria[$st])) {
                $defaults[$st] = (float) $criteria[$st];
            }
        }

        return $defaults;
    }

    public function index(Request $r)
    {
        $q = Inspection::with(['product', 'inspector'])->latest('inspected_at')->latest('id');
        if ($r->stage) {
            $q->where('stage', $r->stage);
        }
        if ($r->status === 'pass') {
            $q->where('passed', true);
        } elseif ($r->status === 'fail') {
            $q->where('passed', false);
        }

        return view('inspections.index', [
            'rows' => $q->get(),
            'products' => Product::orderBy('sku')->get(),
            'limits' => $this->stageLimits(),
            'f' => $r->only('stage', 'status'),
        ]);
    }

    public function store(Request $r)
    {
        $orgId = auth()->user()->organization_id;
        $d = $r->validate([
            'stage' => 'required|in:incoming,in-process,final',
            'product_id' => ['required', Rule::exists('products', 'id')->where('organization_id', $orgId)],
            'lot' => 'required|string|max:40',
            'inspected_at' => 'required|date',
            'sample_qty' => 'required|integer|min:1',
            'defect_qty' => 'required|integer|min:0|lte:sample_qty',
            'notes' => 'nullable|string|max:500',
        ]);

        $limits = $this->stageLimits();
        $defectRate = ($d['defect_qty'] / $d['sample_qty']) * 100;
        $passed = $defectRate <= ($limits[$d['stage']] ?? 3.0);

        $code = 'INS-' . now()->year . '-' . str_pad(Inspection::withoutGlobalScopes()->withTrashed()->count() + 1, 3, '0', STR_PAD_LEFT);

        $ins = Inspection::create($d + [
            'code' => $code,
            'passed' => $passed,
            'inspector_id' => auth()->id(),
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'model_type' => 'Inspection',
            'model_id' => $ins->id,
            'new_status' => $passed ? 'Pass' : 'Failed',
            'action' => 'Recorded ' . $ins->code . ' (' . ($passed ? 'Pass' : 'Failed') . ')',
            'changed_at' => now(),
        ]);

        return $passed
            ? back()->with('ok', $ins->code . ' saved: PASS (' . round($defectRate, 2) . '%).')
            : redirect()->route('ncr.index', ['from' => $ins->id])->with('ok', $ins->code . ' FAILED (' . round($defectRate, 2) . '%). Create NCR below.');
    }
}
