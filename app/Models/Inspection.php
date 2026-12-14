<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inspection extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'organization_id',
        'code',
        'stage',
        'product_id',
        'lot',
        'inspected_at',
        'sample_qty',
        'defect_qty',
        'passed',
        'notes',
        'inspector_id',
    ];

    protected function casts(): array
    {
        return [
            'inspected_at' => 'date',
            'passed' => 'boolean',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
