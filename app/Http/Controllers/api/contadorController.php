<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contador;

class contadorController extends Controller
{
    public function index()
    {
        $contador = contador::all();
        return response()->json($contador);
    }

    public function create(Request $request)
    {
        $contador = contador::create($request->all());
        return response()->json($contador);
    }

}
