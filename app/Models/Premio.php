<?php

namespace App\Models;

class Premio
{
    private static function rutaArchivo()
    {
        return storage_path('app/data/premios.json');
    }

    public static function obtenerTodos()
    {
        $contenido = file_get_contents(self::rutaArchivo());

        return json_decode($contenido, true) ?? [];
    }

    public static function guardarTodos($premios)
    {
        $contenido = json_encode(
            $premios,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        );

        return file_put_contents(
            self::rutaArchivo(),
            $contenido,
            LOCK_EX
        ) !== false;
    }
}
