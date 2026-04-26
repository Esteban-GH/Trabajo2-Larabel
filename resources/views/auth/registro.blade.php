<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            background: linear-gradient(135deg, #0078d7, #004a8f);
            display: flex; align-items: center; justify-content: center;
        }
        .login-box {
            background: rgba(255,255,255,0.95);
            border-radius: 8px;
            padding: 40px;
            width: 340px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
            text-align: center;
        }
        .logo { font-size: 48px; margin-bottom: 10px; }
        h2 { font-size: 20px; color: #1a1a1a; margin-bottom: 6px; }
        .subtitle { font-size: 13px; color: #666; margin-bottom: 24px; }
        input {
            width: 100%; padding: 10px 14px;
            border: 1px solid #ccc; border-radius: 4px;
            font-size: 14px; margin-bottom: 14px;
        }
        input:focus { outline: none; border-color: #0078d7; }
        button {
            width: 100%; padding: 10px;
            background: #0078d7; color: white;
            border: none; border-radius: 4px;
            font-size: 15px; cursor: pointer;
        }
        button:hover { background: #005fa3; }
        .error {
            background: #fee; border: 1px solid #fcc;
            color: #c00; padding: 8px 12px;
            border-radius: 4px; font-size: 13px;
            margin-bottom: 14px; text-align: left;
        }
        .link { margin-top: 16px; font-size: 13px; color: #555; }
        .link a { color: #0078d7; text-decoration: none; }
        .link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="logo">⊞</div>
        <h2>Crear cuenta</h2>

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/registro">
            @csrf
            <input type="text" name="name" placeholder="Nombre de usuario" value="{{ old('name') }}" required autofocus>
            <input type="password" name="password" placeholder="Contraseña" required>
            <input type="password" name="password_confirmation" placeholder="Confirmar contraseña" required>
            <button type="submit">Crear cuenta</button>
        </form>

        <div class="link">
            ¿Ya tienes cuenta? <a href="{{ route('login') }}">Iniciar sesión</a>
        </div>
    </div>
</body>
</html>