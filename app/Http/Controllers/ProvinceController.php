<?php

namespace App\Http\Controllers;
use App\Models\Province;
use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    public function store(Request $request)
    {
        return Province::create($request->all());
    }
}
