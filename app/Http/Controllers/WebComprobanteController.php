<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class WebComprobanteController extends Controller
{
    public function mostrarFormulario()
    {
        return view('subir_comprobante');
    }

    public function subir(Request $request)
    {
        $request->validate([
            'comprobante' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'comprobante.required' => 'Debes seleccionar un comprobante.',
            'comprobante.mimes' => 'Solo se permiten archivos PDF, JPG y PNG.',
            'comprobante.max' => 'El archivo no puede superar los 5 MB.',
        ]);

        $carpeta = public_path('comprobantes');

        if (!File::exists($carpeta)) {
            File::makeDirectory($carpeta, 0755, true);
        }

        $archivo = $request->file('comprobante');

        $nombreArchivo = uniqid() . '.' . $archivo->getClientOriginalExtension();

        $archivo->move($carpeta, $nombreArchivo);

        $rutaDatos = storage_path('app/data/comprobantes.json');

        if (File::exists($rutaDatos)) {
            $comprobantes = json_decode(File::get($rutaDatos), true) ?? [];
        } else {
            $comprobantes = [];
        }

        $comprobantes[] = [
            'nombre' => $archivo->getClientOriginalName(),
            'archivo' => $nombreArchivo,
            'tipo' => $archivo->getClientMimeType(),
        ];

        File::ensureDirectoryExists(dirname($rutaDatos));

        File::put(
            $rutaDatos,
            json_encode($comprobantes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        return redirect('/subir-comprobante')
            ->with('success', 'Comprobante subido correctamente.');
    }

    public function verComprobantes()
    {
        $rutaDatos = storage_path('app/data/comprobantes.json');

        if (File::exists($rutaDatos)) {
            $comprobantes = json_decode(File::get($rutaDatos), true) ?? [];
        } else {
            $comprobantes = [];
        }

        return view('ver_comprobantes', compact('comprobantes'));
    }

}
