
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Rifa </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fce4ec, #f8bbd0);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .contenedor {
            background: white;
            width: 360px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        }

        h1 {
            text-align: center;
            color: #ad1457;
            margin-bottom: 10px;
        }

        p {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #444;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #d81b60;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #ad1457;
        }

        .error {
            color: #c62828;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="contenedor">

        <h1>Rifa</h1>
        <p>Ingresa tus credenciales para continuar</p>

        @if ($errors->has('login'))
            <div class="error">
                {{ $errors->first('login') }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <label>Usuario</label>
            <input type="text" name="usuario" required>

            <label>Contraseña</label>
            <input type="password" name="pass" required>
            
            <label>Resuelve la siguiente operación:</label>

            <p>{{ $numero1 }} + {{ $numero2 }} = ?</p>

            <input
                type="number"
                name="captcha"
                placeholder="Ingresa el resultado"
                required
            >

            @if ($errors->has('captcha'))
            <div class="error">
             {{ $errors->first('captcha') }}
             </div>
            @endif

            <button type="submit">Iniciar sesión</button>
        </form>

    </div>




</body>
</html>
