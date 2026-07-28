<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $fillable = [
        'name',
        'departamento',
    ];

    public function packages()
    {
        return $this->hasMany(Package::class);
    }
}
