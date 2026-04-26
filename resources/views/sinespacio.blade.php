<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error de disco</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #0000aa;
            color: white;
            font-family: 'Courier New', monospace;
            height: 100vh;
            display: flex; align-items: center; justify-content: center;
            flex-direction: column; text-align: center; padding: 40px;
        }
        h1 { font-size: 48px; margin-bottom: 30px; }
        p { font-size: 18px; line-height: 1.8; max-width: 600px; margin-bottom: 40px; }
        a {
            background: #aaaaaa; color: #0000aa;
            padding: 10px 24px; text-decoration: none;
            font-size: 16px; font-weight: bold;
        }
        a:hover { background: white; }
    </style>
</head>
<body>
    <h1>:(</h1>
    <h2 style="margin-bottom:20px;font-size:24px;">DISK_FULL_ERROR</h2>
    <p>
        Tu disco está lleno. No puedes almacenar más canciones.<br>
        Elimina alguna canción de tu biblioteca para liberar espacio.
    </p>
    <a href="{{ route('desktop') }}">Volver al inicio</a>
</body>
</html>