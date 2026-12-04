
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir comprobante</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fff0f6, #fce4ec);
            margin: 0;
            padding: 30px;
        }

        .contenedor {
            max-width: 500px;
            margin: 60px auto;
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
            margin: 20px 0 10px;
            font-weight: bold;
        }

        input[type="file"] {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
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

        .mensaje {
            margin-top: 15px;
            padding: 12px;
            border-radius: 7px;
            background: #e8f5e9;
            color: #2e7d32;
        }

        .error {
            margin-top: 15px;
            color: #c62828;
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

    <h1>Subir comprobante</h1>

    @if (session('success'))
        <div class="mensaje">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ url('/subir-comprobante') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <label>Selecciona tu comprobante:</label>

        <input
            type="file"
            name="comprobante"
            accept=".pdf,.jpg,.jpeg,.png"
            required
        >

        <p>Formatos permitidos: PDF, JPG y PNG.</p>
        <p>Tamaño máximo: 5 MB.</p>

        <button type="submit">Subir comprobante</button>

    </form>

    <a class="volver" href="{{ url('/panel') }}">Volver al panel</a>

</div>

</body>
</html>
