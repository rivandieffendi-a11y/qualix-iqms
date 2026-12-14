<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $r)
    {
        $pid = $r->product ? (int) $r->product : null;
        return view('reports.index', [
            'k' => DashboardController::computeKpi($pid),
            'products' => Product::orderBy('sku')->get(),
            'pid' => $pid,
        ]);
    }

    public function exportCsv(Request $r)
    {
        $pid = $r->product ? (int) $r->product : null;
        $k = DashboardController::computeKpi($pid);

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="qualix-copq-report-' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($k) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Qualix IQMS - Quality & COPQ Report', now()->format('d M Y H:i')]);
            fputcsv($out, ['Defect Rate (%)', $k['dr'], 'FTT (%)', $k['ftt'], 'Estimated COPQ (IDR)', $k['cost']]);
            fputcsv($out, []);
            fputcsv($out, ['NCR Code', 'Product', 'Defect Type', 'Severity', 'Disposition', 'Qty', 'Estimated Cost (IDR)']);
            foreach ($k['copq_ncrs'] as $x) {
                fputcsv($out, [
                    $x->code,
                    $x->product->name ?? '-',
                    $x->defect_type,
                    $x->severity,
                    $x->disposition,
                    $x->qty,
                    $x->qty * ($x->product->unit_price ?? 0),
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $r)
    {
        $pid = $r->product ? (int) $r->product : null;
        return view('reports.print', [
            'k' => DashboardController::computeKpi($pid),
            'org' => auth()->user()->organization,
        ]);
    }
}
