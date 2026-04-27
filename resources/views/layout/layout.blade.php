<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wilson XD</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh; overflow: hidden; display: flex;
        }
        .desktop-bg {
            flex: 1;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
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
        
        .sidebar .logo { 
            background: #0078d7; 
            margin-bottom: 10px; 
            display: flex;
            flex-wrap: wrap;
            width: 40px;
            height: 40px;
            padding: 8px;
            gap: 2px;
        }
        .win-block {
            width: calc(50% - 2px);
            height: calc(50% - 2px);
            background: white;
        }

        .sidebar .spacer { flex: 1; }
        .sidebar form {
            width: 100%;
            display: flex;
            justify-content: center;
            padding-bottom: 10px;
        }
        .sidebar form button {
            color: white; 
            background: #e81123; 
            border: none;
            width: 42px; 
            height: 42px; 
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px; 
            cursor: pointer; 
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .sidebar form button:hover { 
            background: #ff0000; 
            transform: scale(1.05);
        }
        .content-area { 
            position: absolute; 
            inset: 20px 80px 20px 20px; 
        }
        .content-area:has(.app-window) {
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }
        .desktop-icons {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .desktop-icon {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: white;
            width: 80px;
        }
        .icon-box {
            width: 55px;
            height: 55px;
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 5px;
            color: white;
        }
        .desktop-icon span {
            font-size: 12px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.8);
            font-weight: bold;
        }
        .app-window {
            background: #fff; 
            border-radius: 6px;
            overflow: hidden; 
            box-shadow: 0 4px 25px rgba(0,0,0,0.5); 
            width: 780px; 
            min-height: 500px;
            position: relative;
            display: flex;
            flex-direction: column;
        }
        .app-titlebar {
            background: #c8d8f0; padding: 10px 16px;
            font-weight: bold; font-size: 14px;
            border-bottom: 1px solid #a0b8d8;
            display: flex; align-items: center; justify-content: space-between;
        }
        .app-titlebar a.cerrar {
            text-decoration: none; color: #333; font-size: 16px;
            width: 28px; height: 28px; display: flex; align-items: center;
            justify-content: center; border-radius: 4px;
        }
        .app-titlebar a.cerrar:hover { background: #e81123; color: white; }
        .avatar-sidebar {
            font-size: 22px; width: 44px; height: 44px;
            display: flex; align-items: center; justify-content: center;
            background: rgba(255,255,255,0.15); border-radius: 50%;
        }
    </style>
</head>
<body>
    @php
        $wallpaper = auth()->user()->wallpaper;
        $bgImage = '/wallpapers/' . $wallpaper . '.jpg';
        $avatares = ['avatar1' => '😀', 'avatar2' => '😎', 'avatar3' => '🤖', 'avatar4' => '👾', 'avatar5' => '🦊'];
        $emojiAvatar = $avatares[auth()->user()->avatar] ?? '😀';
    @endphp

    <div class="desktop-bg" style="background-image: url('{{ $bgImage }}');">
        <div class="content-area">
            @yield('content')
        </div>
    </div>

    <nav class="sidebar">
        <a href="{{ route('desktop') }}" class="logo {{ request()->routeIs('desktop') ? 'active' : '' }}">
            <div class="win-block"></div>
            <div class="win-block"></div>
            <div class="win-block"></div>
            <div class="win-block"></div>
        </a>
        <a href="{{ route('lares') }}" class="{{ request()->routeIs('lares') ? 'active' : '' }}">⬇</a>
        <a href="{{ route('musica') }}" class="{{ request()->routeIs('musica') ? 'active' : '' }}">♪</a>
        <a href="{{ route('juegos') }}" class="{{ request()->routeIs('juegos') ? 'active' : '' }}">♞</a>
        <a href="{{ route('panel') }}" class="{{ request()->routeIs('panel') ? 'active' : '' }}">⚙</a>
        <div class="spacer"></div>
        <div style="display:flex;flex-direction:column;align-items:center;gap:3px;margin-bottom:15px;">
            <div class="avatar-sidebar">{{ $emojiAvatar }}</div>
            <span style="color:white;font-size:10px;text-align:center;width:54px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                {{ auth()->user()->name }}
            </span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" title="Cerrar Sesión">➜</button>
        </form>
    </nav>
</body>
</html>