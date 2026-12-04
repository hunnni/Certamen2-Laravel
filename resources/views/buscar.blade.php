
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar participantes</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fff0f6, #fce4ec);
            margin: 0;
            padding: 30px;
        }

        .contenedor {
            max-width: 500px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #c2185b;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input {
            width: 100%;
            box-sizing: border-box;
            padding: 11px;
            margin-top: 6px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 12px;
            border: none;
            border-radius: 7px;
            background: #d81b60;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .resultado {
            margin-top: 25px;
            padding: 15px;
            border-radius: 8px;
            background: #fce4ec;
        }

        .error {
            margin-top: 25px;
            padding: 15px;
            border-radius: 8px;
            background: #ffebee;
            color: #c62828;
            text-align: center;
        }

        .volver {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #c2185b;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <h1>Buscar participante</h1>

    <form action="{{ url('/buscar') }}" method="GET">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ $nombre }}" required>

        <label>Apellido:</label>
        <input type="text" name="apellido" value="{{ $apellido }}" required>

        <label>Ciudad:</label>
        <input type="text" name="ciudad" value="{{ $ciudad }}" required>

        <label>Categoría:</label>
        <input type="text" name="categoria" value="{{ $categoria }}" required>

        <button type="submit">Buscar participante</button>

    </form>

    @if ($buscado)

        @if ($resultado)
            <div class="resultado">
                <h3>Participante encontrado</h3>

                <p><strong>Nombre:</strong> {{ $resultado['nombre'] }}</p>
                <p><strong>Apellido:</strong> {{ $resultado['apellido'] }}</p>
                <p><strong>Ciudad:</strong> {{ $resultado['ciudad'] }}</p>
                <p><strong>Categoría:</strong> {{ $resultado['categoria'] }}</p>
            </div>
        @else
            <div class="error">
                <strong>Participante no encontrado.</strong>
                <p>Los datos ingresados no coinciden.</p>
            </div>
        @endif

    @endif

    <a class="volver" href="{{ url('/panel') }}">Volver al panel</a>

</div>

</body>
</html>
