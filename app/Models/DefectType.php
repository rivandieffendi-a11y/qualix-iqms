<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DefectType extends Model
{
    protected $fillable = [
        'organization_id',
        'name',
        'default_severity',
        'description',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
