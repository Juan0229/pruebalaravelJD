<?php

namespace App\Http\Controllers;
use App\Models\Truck;
use Illuminate\Http\Request;

class TruckController extends Controller
{
    public function store(Request $request ){
        return truck::create($request->all());
    }
}
