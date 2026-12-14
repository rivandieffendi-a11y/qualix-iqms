<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ncr extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'organization_id',
        'code',
        'inspection_id',
        'product_id',
        'defect_type_id',
        'lot',
        'defect_type',
        'qty',
        'severity',
        'disposition',
        'description',
        'photo_path',
        'status',
        'created_by',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function inspection()
    {
        return $this->belongsTo(Inspection::class);
    }

    public function capa()
    {
        return $this->hasOne(Capa::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
