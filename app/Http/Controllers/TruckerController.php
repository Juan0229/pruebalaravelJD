<?php

namespace App\Http\Controllers;
use App\Models\Trucker;
use Illuminate\Http\Request;

class TruckerController extends Controller
{
       public function store(Request $request){
        return Trucker::create($request->all());
}
}


