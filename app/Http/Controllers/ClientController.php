<?php

namespace App\Http\Controllers;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
   public function store(Request $request){
        return Client::create($request->all());
}
}
