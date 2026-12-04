
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver comprobantes</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fff0f6, #fce4ec);
            margin: 0;
            padding: 30px;
        }

        .contenedor {
            max-width: 900px;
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

        .comprobante {
            margin-top: 25px;
            padding: 20px;
            border: 1px solid #f3c4d5;
            border-radius: 10px;
        }

        .comprobante img {
            display: block;
            max-width: 100%;
            max-height: 450px;
            margin: 15px auto;
            border-radius: 8px;
        }

        .pdf {
            display: inline-block;
            padding: 10px 15px;
            background: #d81b60;
            color: white;
            text-decoration: none;
            border-radius: 7px;
        }

        .volver {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #c2185b;
            text-decoration: none;
        }

        .vacio {
            text-align: center;
            padding: 30px;
            color: #777;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <h1>Comprobantes subidos</h1>

    @forelse ($comprobantes as $comprobante)

        <div class="comprobante">

            <h3>{{ $comprobante['nombre'] }}</h3>

            @if (in_array(strtolower(pathinfo($comprobante['archivo'], PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png']))
                <img
                    src="{{ asset('comprobantes/' . $comprobante['archivo']) }}"
                    alt="Comprobante"
                >
            @elseif (strtolower(pathinfo($comprobante['archivo'], PATHINFO_EXTENSION)) === 'pdf')
                <a
                    class="pdf"
                    href="{{ asset('comprobantes/' . $comprobante['archivo']) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Abrir PDF
                </a>
            @endif

        </div>

    @empty

        <div class="vacio">
            <p>No hay comprobantes subidos todavía.</p>
        </div>

    @endforelse

    <a class="volver" href="{{ url('/panel') }}">Volver al panel</a>

</div>

</body>
</html>
