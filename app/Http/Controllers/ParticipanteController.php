<?php

namespace App\Http\Controllers;

use App\Models\Participante;
use Illuminate\Http\Request;

class ParticipanteController extends Controller
{
   
    public function index()
    {
        $participantes = Participante::obtenerTodos();

        return response()->json($participantes, 200);
    }

    
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'numero_rifa' => 'required|integer|min:1',
        ]);

        $participantes = Participante::obtenerTodos();

        foreach ($participantes as $participante) {
            if ($participante['numero_rifa'] == $datos['numero_rifa']) {
                return response()->json([
                    'mensaje' => 'El número de rifa ya está registrado'
                ], 409);
            }
        }

        $ultimoId = 0;

        foreach ($participantes as $participante) {
            $ultimoId = max($ultimoId, $participante['id']);
        }

        $datos['id'] = $ultimoId + 1;

        $participantes[] = $datos;

        Participante::guardarTodos($participantes);

        return response()->json([
            'mensaje' => 'Participante registrado correctamente',
            'participante' => $datos
        ], 201);
    }

   
    public function update(Request $request, $id)
    {
        $participantes = Participante::obtenerTodos();

        $datos = $request->validate([
            'nombre' => 'sometimes|required|string|max:100',
            'apellido' => 'sometimes|required|string|max:100',
            'numero_rifa' => 'sometimes|required|integer|min:1',
        ]);

        foreach ($participantes as &$participante) {
            if ($participante['id'] == $id) {

                foreach ($participantes as $otro) {
                    if (
                        $otro['id'] != $id &&
                        isset($datos['numero_rifa']) &&
                        $otro['numero_rifa'] == $datos['numero_rifa']
                    ) {
                        return response()->json([
                            'mensaje' => 'El número de rifa ya está registrado'
                        ], 409);
                    }
                }

                $participante = array_merge($participante, $datos);

                unset($participante);

                Participante::guardarTodos($participantes);

                return response()->json([
                    'mensaje' => 'Participante actualizado correctamente'
                ], 200);
            }
        }

        unset($participante);

        return response()->json([
            'mensaje' => 'Participante no encontrado'
        ], 404);
    }

    
    public function destroy($id)
    {
        $participantes = Participante::obtenerTodos();

        $cantidadAnterior = count($participantes);

        $participantes = array_values(array_filter(
            $participantes,
            fn($participante) => $participante['id'] != $id
        ));

        if (count($participantes) === $cantidadAnterior) {
            return response()->json([
                'mensaje' => 'Participante no encontrado'
            ], 404);
        }

        Participante::guardarTodos($participantes);

        return response()->json([
            'mensaje' => 'Participante eliminado correctamente'
        ], 200);
    }
}
