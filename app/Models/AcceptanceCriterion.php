<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcceptanceCriterion extends Model
{
    protected $table = 'acceptance_criteria';

    protected $fillable = [
        'organization_id',
        'stage',
        'max_defect_rate',
        'description',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
