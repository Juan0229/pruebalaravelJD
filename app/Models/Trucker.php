<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trucker extends Model
{
    protected $fillable = [
        'Nombre',
        'Celular',
        'Poblacion',
        'Salario',
    ];

    public function truck()
    {
        return $this->hasOne(Truck::class);
    }

    public function packages()
    {
        return $this->hasMany(Package::class);
    }
}
