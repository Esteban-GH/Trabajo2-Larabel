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
        .sidebar .logo { background: #0078d7; margin-bottom: 10px; font-size: 22px; }
        .sidebar .spacer { flex: 1; }
        .sidebar form button {
            color: white; background: none; border: none;
            width: 44px; height: 44px; font-size: 20px;
            border-radius: 4px; cursor: pointer; transition: background 0.2s;
        }
        .sidebar form button:hover { background: rgba(255,255,255,0.2); }
        .content-area { position: absolute; inset: 20px 80px 20px 20px; }
        .app-window {
            background: rgba(255,255,255,0.92); border-radius: 6px;
            overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.4); max-width: 750px;
        }
        .app-titlebar {
            background: #c8d8f0; padding: 10px 16px;
            font-weight: bold; font-size: 15px;
            border-bottom: 1px solid #a0b8d8;
            display: flex; align-items: center; justify-content: space-between;
        }
        .app-titlebar a.cerrar {
            text-decoration: none; color: #555; font-size: 16px;
            width: 24px; height: 24px; display: flex; align-items: center;
            justify-content: center; border-radius: 3px;
        }
        .app-titlebar a.cerrar:hover { background: #e81123; color: white; }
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
        .disk-indicator {
            padding: 6px 8px; background: rgba(0,0,0,0.3);
            border-radius: 4px; color: white; font-size: 11px; text-align: center;
            width: 44px;
        }
        .disk-bar {
            width: 100%; height: 4px; background: rgba(255,255,255,0.3);
            border-radius: 2px; margin-top: 3px;
        }
        .disk-bar-fill { height: 100%; border-radius: 2px; background: #4caf50; }
        .disk-bar-fill.warning { background: #ff9800; }
        .disk-bar-fill.danger { background: #f44336; }
        .avatar-sidebar {
            font-size: 22px; width: 44px; height: 44px;
            display: flex; align-items: center; justify-content: center;
            background: rgba(255,255,255,0.15); border-radius: 50%;
        }
    </style>
</head>
<body>
    @php
        $totalSongs = auth()->user()->songs()->count();
        $porcentaje = ($totalSongs / 3) * 100;
        $wallpaper = auth()->user()->wallpaper;
        $bgImage = '/wallpapers/' . $wallpaper . '.jpg';
        $avatares = [
            'avatar1' => '😀',
            'avatar2' => '😎',
            'avatar3' => '🤖',
            'avatar4' => '👾',
            'avatar5' => '🦊',
        ];
        $emojiAvatar = $avatares[auth()->user()->avatar] ?? '😀';
    @endphp

    <div class="desktop-bg" style="background-image: url('{{ $bgImage }}');">
        <div class="content-area">
            @yield('content')
        </div>
    </div>

    <nav class="sidebar">
        <a href="{{ route('desktop') }}" class="logo {{ request()->routeIs('desktop') ? 'active' : '' }}" title="Inicio">⊞</a>
        <a href="{{ route('lares') }}" class="{{ request()->routeIs('lares') ? 'active' : '' }}" title="Lares Downloads">⬇</a>
        <a href="{{ route('musica') }}" class="{{ request()->routeIs('musica') ? 'active' : '' }}" title="Música">♪</a>
        <a href="{{ route('juegos') }}" class="{{ request()->routeIs('juegos') ? 'active' : '' }}" title="Juegos">♞</a>
        <a href="{{ route('panel') }}" class="{{ request()->routeIs('panel') ? 'active' : '' }}" title="Panel de control">⚙</a>

        <div class="spacer"></div>

        {{-- Avatar + nombre --}}
        <div style="display:flex;flex-direction:column;align-items:center;gap:3px;">
            <div class="avatar-sidebar" title="{{ auth()->user()->name }}">
                {{ $emojiAvatar }}
            </div>
            <span style="color:white;font-size:9px;text-align:center;width:54px;
                overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                {{ auth()->user()->name }}
            </span>
        </div>

        {{-- Indicador de disco --}}
        <div class="disk-indicator">
            {{ $totalSongs }}/3
            <div class="disk-bar">
                <div class="disk-bar-fill {{ $porcentaje >= 100 ? 'danger' : ($porcentaje >= 66 ? 'warning' : '') }}"
                     style="width: {{ $porcentaje }}%"></div>
            </div>
        </div>

        {{-- Cerrar sesión --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" title="Cerrar sesión">⏻</button>
        </form>
    </nav>
</body>
</html>