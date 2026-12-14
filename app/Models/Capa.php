<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Capa extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'organization_id',
        'code',
        'ncr_id',
        'why',
        'corrective',
        'preventive',
        'pic_id',
        'due_date',
        'status',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'why' => 'array',
            'due_date' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status !== 'Closed' && $this->due_date && $this->due_date->lt(today());
    }

    public function ncr()
    {
        return $this->belongsTo(Ncr::class);
    }

    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
