<?php

namespace App\Http\Controllers;

use App\Models\Premio;

class PremioController extends Controller
{
    
    public function index()
    {
        $premios = Premio::obtenerTodos();

        return response()->json($premios, 200);
    }
}
