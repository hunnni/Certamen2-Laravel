<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebRifaController extends Controller
{
    public function index()
    {
        $cantidad = session('cantidad_rifa', 0);
        $total = $cantidad * 2000;

        return view('rifa', compact('cantidad', 'total'));
    }

    public function agregar()
    {
        $cantidad = session('cantidad_rifa', 0);

        session(['cantidad_rifa' => $cantidad + 1]);

        return redirect('/rifa');
    }

    public function quitar()
    {
        $cantidad = session('cantidad_rifa', 0);

        if ($cantidad > 0) {
            session(['cantidad_rifa' => $cantidad - 1]);
        }

        return redirect('/rifa');
    }
}
