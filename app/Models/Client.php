<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'direccion',
        'celular',
    ];

    public function packages()
    {
        return $this->hasMany(Package::class);
    }
}
