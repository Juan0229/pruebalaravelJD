<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Truck extends Model
{
    protected $table = 'truks';

    protected $fillable = [
        'placa',
        'cilindrada',
        'modelo',
        'trucker_id',
    ];

    public function trucker()
    {
        return $this->belongsTo(Trucker::class);
    }
}
