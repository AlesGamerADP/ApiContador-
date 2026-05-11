<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\contadorController;

Route::get('/contador', function ()
{
    return "Contador";
});

Route::post('/contador', [contadorController::class, 'create']);




