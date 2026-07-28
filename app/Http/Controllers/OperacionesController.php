<?php

namespace App\Http\Controllers;

use App\Models\Trucker;
use App\Models\Truck;
use App\Models\Client;
use App\Models\Package;

class OperacionesController extends Controller
{
    public function paquetesPorCamionero()
    {
        $truckers = Trucker::with(['packages.province', 'truck'])->get();
        return response()->json($truckers);
    }

    public function clientesConPaquetes()
    {
        $clients = Client::with('packages')->get();
        return response()->json($clients);
    }

    public function camionesConCamionero()
    {
        $trucks = Truck::with('trucker')->get();
        return response()->json($trucks);
    }
}
