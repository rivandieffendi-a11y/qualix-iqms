<?php

namespace App\Http\Middleware;

use App\Models\{AcceptanceCriterion, ActivityLog, AuditFinding, Capa, DefectType, Document, Inspection, InternalAudit, Ncr, Notification, Product};
use Closure;
use Illuminate\Http\Request;

class ApplyUmkmScope
{
    private static bool $done = false;

    public function handle(Request $request, Closure $next)
    {
        if (!self::$done) {
            self::$done = true;

            $models = [
                Product::class,
                DefectType::class,
                AcceptanceCriterion::class,
                Inspection::class,
                Ncr::class,
                Capa::class,
                Document::class,
                InternalAudit::class,
                AuditFinding::class,
                Notification::class,
                ActivityLog::class,
            ];

            foreach ($models as $m) {
                $m::addGlobalScope('organization', function ($q) {
                    $u = auth()->user();
                    if (!$u || $u->role === 'admin') {
                        return;
                    }
                    $u->organization_id
                        ? $q->where($q->getModel()->getTable() . '.organization_id', $u->organization_id)
                        : $q->whereRaw('1 = 0');
                });

                $m::creating(function ($row) {
                    $u = auth()->user();
                    if ($u && $u->role !== 'admin' && empty($row->organization_id)) {
                        $row->organization_id = $u->organization_id;
                    }
                });
            }
        }

        return $next($request);
    }
}
