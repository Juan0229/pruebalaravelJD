<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'descripcion',
        'direccion',
        'trucker_id',
        'client_id',
        'province_id',
    ];

    public function trucker()
    {
        return $this->belongsTo(Trucker::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }
}
