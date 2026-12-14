<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditFinding extends Model
{
    protected $fillable = [
        'organization_id',
        'internal_audit_id',
        'type',
        'clause',
        'description',
        'status',
        'ncr_id',
    ];

    public function audit()
    {
        return $this->belongsTo(InternalAudit::class, 'internal_audit_id');
    }

    public function ncr()
    {
        return $this->belongsTo(Ncr::class);
    }
}
