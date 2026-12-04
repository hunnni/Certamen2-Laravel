<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebBusquedaController extends Controller
{
    public function index(Request $request)
    {
        $participantes = [
            [
                "nombre" => "Fernanda",
                "apellido" => "Trigo",
                "ciudad" => "Valparaiso",
                "categoria" => "Grupo A"
            ],
            [
                "nombre" => "Max",
                "apellido" => "Verstappen",
                "ciudad" => "Playa ancha",
                "categoria" => "Grupo a"
            ],
            [
                "nombre" => "Constanza",
                "apellido" => "Espinoza",
                "ciudad" => "Valparaiso",
                "categoria" => "Grupo a"
            ],
            [
                "nombre" => "Universidad",
                "apellido" => "Playa ancha",
                "ciudad" => "Valparaiso",
                "categoria" => "Grupo b"
            ],
        ];

        $resultado = null;
        $buscado = $request->has('nombre');

        $nombre = trim($request->input('nombre', ''));
        $apellido = trim($request->input('apellido', ''));
        $ciudad = trim($request->input('ciudad', ''));
        $categoria = trim($request->input('categoria', ''));

        if ($buscado) {
            foreach ($participantes as $participante) {
                if (
                    strcasecmp($participante['nombre'], $nombre) === 0 &&
                    strcasecmp($participante['apellido'], $apellido) === 0 &&
                    strcasecmp($participante['ciudad'], $ciudad) === 0 &&
                    strcasecmp($participante['categoria'], $categoria) === 0
                ) {
                    $resultado = $participante;
                    break;
                }
            }
        }

        return view('buscar', compact(
            'resultado',
            'buscado',
            'nombre',
            'apellido',
            'ciudad',
            'categoria'
        ));
    }
}
