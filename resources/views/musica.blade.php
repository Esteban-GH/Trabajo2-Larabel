@extends('layout.layout')

@section('content')
@php
    $totalSongs = auth()->user()->songs()->count();
    if ($totalSongs == 0) $porcentaje = 0;
    elseif ($totalSongs == 1) $porcentaje = 33;
    elseif ($totalSongs == 2) $porcentaje = 66;
    else $porcentaje = 100;
    $colorBarra = ($porcentaje >= 100) ? '#f44336' : (($porcentaje >= 66) ? '#ff9800' : '#4caf50');
@endphp

<div class="app-window">
    <div class="app-titlebar">
        <span>♪ Mi Música</span>
        <a href="{{ route('desktop') }}" class="cerrar">✕</a>
    </div>
    
    <div style="flex: 1; overflow-y: auto; padding-bottom: 70px;">
        <table style="width:100%; border-collapse:collapse; font-size:14px;">
            <thead>
                <tr style="border-bottom:2px solid #ddd; background: #f9f9f9; position: sticky; top: 0;">
                    <th style="padding:10px 16px; text-align:left; width:40px;"></th>
                    <th style="padding:10px 16px; text-align:left;">Título</th>
                    <th style="padding:10px 16px; text-align:left;">Artista</th>
                    <th style="padding:10px 16px; text-align:left;">Fecha</th>
                    <th style="padding:10px 16px; text-align:center;">Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($songs as $song)
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:10px 16px; font-size:18px;">♪</td>
                    <td style="padding:10px 16px;">{{ $song->title }}</td>
                    <td style="padding:10px 16px;">{{ $song->artist }}</td>
                    <td style="padding:10px 16px;">{{ $song->created_at_display }}</td>
                    <td style="padding:10px 16px; text-align:center;">
                        <form method="POST" action="{{ route('musica.eliminar', $song->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:#e81123; color:white; border:none; padding:6px 14px; border-radius:3px; cursor:pointer; font-size:13px; font-weight:bold;">
                                🗑 Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding:40px; text-align:center; color:#888;">
                        No tienes canciones descargadas.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="position: absolute; bottom: 0; right: 0; left: 0; background: white; padding: 12px 20px; display: flex; justify-content: flex-end; border-top: 1px solid #ddd;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 13px; color: #333;">Uso de disco</span>
            <div style="width: 180px; height: 18px; background: #eee; border: 1px solid #ccc; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                <div style="position: absolute; left: 0; top: 0; height: 100%; width: {{ $porcentaje }}%; background: {{ $colorBarra }};"></div>
                <span style="position: relative; z-index: 2; font-size: 11px; font-weight: bold; color: black;">
                    {{ $porcentaje }} %
                </span>
            </div>
        </div>
    </div>
</div>
@endsection