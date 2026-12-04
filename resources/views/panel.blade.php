
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel principal - Rifa UPLA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff5f8;
        }

        header {
            background: #d81b60;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
            font-size: 24px;
        }

        .contenido {
            max-width: 1000px;
            margin: 50px auto;
            padding: 20px;
        }

        .bienvenida {
            text-align: center;
            margin-bottom: 40px;
        }

        .bienvenida h2 {
            color: #ad1457;
        }

        .opciones {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .tarjeta {
            background: white;
            padding: 30px 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .tarjeta h3 {
            color: #ad1457;
        }

        .tarjeta p {
            color: #666;
        }

        .tarjeta a {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 20px;
            background: #d81b60;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .cerrar {
            background: white;
            color: #d81b60;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<header>
    <h1>Rifa </h1>

    <form action="{{ url('/logout') }}" method="POST">
        @csrf
        <button class="cerrar" type="submit">Cerrar sesión</button>
    </form>
</header>

<div class="contenido">

    <div class="bienvenida">
        <h2>Bienvenido al panel principal</h2>
        <p>Selecciona la funcionalidad que deseas utilizar.</p>
    </div>

    <div class="opciones">

        <div class="tarjeta">
            <h3>Administrar rifa</h3>
            <p>Agregar o quitar números de la rifa y consultar el total.</p>
            <a href="{{ url('/rifa') }}">Ingresar</a>
        </div>

        <div class="tarjeta">
            <h3>Buscar participantes</h3>
            <p>Encontrar participantes usando sus datos.</p>
            <a href="{{ url('/buscar') }}">Ingresar</a>
        </div>

        <div class="tarjeta">
            <h3>Subir comprobante</h3>
            <p>Adjuntar un archivo como comprobante de pago.</p>
            <a href="{{ url('/subir-comprobante') }}">Ingresar</a>
        </div>

        <div class="tarjeta">
            <h3>Ver comprobantes</h3>
            <p>Consultar los archivos que se han subido.</p>
            <a href="{{ url('/ver-comprobantes') }}">Ingresar</a>
        </div>

    </div>

</div>

</body>
</html>
