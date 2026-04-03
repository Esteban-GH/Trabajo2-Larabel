<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RetroOS</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh; overflow: hidden; display: flex;
        }
        .desktop-bg {
    flex: 1;
    background-image: url('/retroios/public/fondo1.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    image-rendering: auto;
    position: relative;
}
        .sidebar {
            width: 60px; background: #1a5ca8;
            display: flex; flex-direction: column;
            align-items: center; padding: 10px 0; gap: 10px; z-index: 100;
        }
        .sidebar a {
            color: white; text-decoration: none;
            width: 44px; height: 44px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 4px; font-size: 20px; transition: background 0.2s;
        }
        .sidebar a:hover { background: rgba(255,255,255,0.2); }
        .sidebar a.active { background: rgba(255,255,255,0.25); }
        .sidebar .logo { background: #0078d7; margin-bottom: 10px; font-size: 22px; }
        .sidebar .spacer { flex: 1; }
        .content-area { position: absolute; inset: 20px 80px 20px 20px; }
        .app-window {
            background: rgba(255,255,255,0.92); border-radius: 6px;
            overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.4); max-width: 700px;
        }
        .app-titlebar {
            background: #c8d8f0; padding: 10px 16px;
            font-weight: bold; font-size: 15px;
            border-bottom: 1px solid #a0b8d8;
            display: flex; align-items: center; justify-content: space-between;
        }
        .desktop-icons { padding: 20px; }
        .desktop-icon {
            display: inline-flex; flex-direction: column; align-items: center;
            width: 80px; margin-bottom: 10px; text-decoration: none;
            color: white; text-shadow: 1px 1px 2px rgba(0,0,0,0.8);
        }
        .desktop-icon .icon-box {
            width: 48px; height: 48px;
            background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3);
            border-radius: 4px; display: flex; align-items: center; justify-content: center;
            font-size: 24px; margin-bottom: 4px; transition: background 0.2s;
        }
        .desktop-icon:hover .icon-box { background: rgba(255,255,255,0.35); }
        .desktop-icon span { font-size: 12px; text-align: center; }
    </style>
</head>
<body>
    <div class="desktop-bg">
        <div class="content-area">
            @yield('content')
        </div>
    </div>
    <nav class="sidebar">
        <a href="{{ route('desktop') }}" class="logo {{ request()->routeIs('desktop') ? 'active' : '' }}" title="Inicio">⊞</a>
        <div class="spacer"></div>
        <a href="{{ route('musica') }}" class="{{ request()->routeIs('musica') ? 'active' : '' }}" title="Música">♪</a>
        <a href="{{ route('juegos') }}" class="{{ request()->routeIs('juegos') ? 'active' : '' }}" title="Juegos">♞</a>
    </nav>
</body>
</html>