<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Rifa - Rifa </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fff0f5, #fce4ec);
            color: #444;
        }

        header {
            background: white;
            padding: 22px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        header h1 {
            color: #d63384;
            margin: 0;
        }

        .contenedor {
            max-width: 750px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .tarjeta {
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            text-align: center;
        }

        h2 {
            color: #b52b70;
        }

        .cantidad {
            font-size: 55px;
            font-weight: bold;
            color: #d63384;
            margin: 20px 0;
        }

        .total {
            font-size: 25px;
            font-weight: bold;
            color: #b52b70;
            margin: 25px 0;
        }

        .botones {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .boton {
            padding: 13px 24px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
        }

        .agregar {
            background: #d63384;
            color: white;
        }

        .quitar {
            background: #f8d7e5;
            color: #9c245e;
        }

        .volver {
            background: white;
            color: #d63384;
            border: 1px solid #d63384;
        }

        .boton:hover {
            opacity: 0.85;
        }

        .informacion {
            color: #777;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<header>
    <h1>Rifa </h1>
    <a href="{{ url('/panel') }}" class="boton volver">
        Volver al panel
    </a>
</header>

<div class="contenedor">

    <div class="tarjeta">

        <h2>Administrar mi rifa</h2>

        <p>Números seleccionados</p>

        <div class="cantidad">
            {{ $cantidad }}
        </div>

        <p>Precio por número: $2.000</p>

        <div class="total">
            Total a pagar: ${{ number_format($total, 0, ',', '.') }}
        </div>

        <div class="botones">

            <form action="{{ url('/rifa/agregar') }}" method="POST">
                @csrf
                <button type="submit" class="boton agregar">
                    + Agregar número
                </button>
            </form>

            <form action="{{ url('/rifa/quitar') }}" method="POST">
                @csrf
                <button type="submit" class="boton quitar">
                    - Quitar número
                </button>
            </form>

        </div>

        <p class="informacion">
            Puedes agregar o quitar números según tus necesidades.
        </p>

    </div>

</div>

</body>
</html>
