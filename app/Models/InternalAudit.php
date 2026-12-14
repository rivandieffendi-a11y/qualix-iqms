<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InternalAudit extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'organization_id',
        'code',
        'audit_date',
        'area',
        'iso_clause',
        'auditor_id',
        'status',
        'summary',
    ];

    protected function casts(): array
    {
        return [
            'audit_date' => 'date',
        ];
    }

    public function auditor()
    {
        return $this->belongsTo(User::class, 'auditor_id');
    }

    public function findings()
    {
        return $this->hasMany(AuditFinding::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
