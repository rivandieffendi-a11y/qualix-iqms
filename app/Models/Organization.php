<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organization extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'monogram',
        'industry',
        'phone',
        'address',
        'status',
        'limit_incoming',
        'limit_inprocess',
        'limit_final',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function inspections()
    {
        return $this->hasMany(Inspection::class);
    }

    public function ncrs()
    {
        return $this->hasMany(Ncr::class);
    }
}
