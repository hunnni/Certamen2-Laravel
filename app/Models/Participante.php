<?php

namespace App\Models;

class Participante
{
    private static function rutaArchivo()
    {
        return storage_path('app/data/participantes.json');
    }

    public static function obtenerTodos()
    {
        $contenido = file_get_contents(self::rutaArchivo());

        return json_decode($contenido, true) ?? [];
    }

    public static function guardarTodos($participantes)
    {
        $contenido = json_encode(
            $participantes,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );

        return file_put_contents(
            self::rutaArchivo(),
            $contenido,
            LOCK_EX
        ) !== false;
    }

    public static function buscarPorId($id)
    {
        $participantes = self::obtenerTodos();

        foreach ($participantes as $participante) {
            if ($participante['id'] == $id) {
                return $participante;
            }
        }

        return null;
    }
}
