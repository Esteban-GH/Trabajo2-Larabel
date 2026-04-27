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
        <span>⚙ Panel de Control</span>
        <a href="{{ route('desktop') }}" class="cerrar">✕</a>
    </div>
    
    <div style="padding:30px; flex: 1;">
        <form method="POST" action="{{ route('panel.guardar') }}">
            @csrf
            <h3 style="margin-bottom:15px; font-size:16px;">Fondo de escritorio</h3>
            <div style="display:flex; gap:15px; margin-bottom:30px;">
                @foreach(['wallpaper1','wallpaper2','wallpaper3','wallpaper4','wallpaper5'] as $key)
                <label style="cursor:pointer; position: relative;">
                    <input type="radio" name="wallpaper" value="{{ $key }}" {{ auth()->user()->wallpaper == $key ? 'checked' : '' }} style="display:none;" onchange="updateWp(this)">
                    <div id="wp-{{ $key }}" style="width:130px; height:80px; border-radius:5px; background-image:url('/wallpapers/{{ $key }}.jpg'); background-size:cover; border: {{ auth()->user()->wallpaper == $key ? '4px solid #cc0000' : '2px solid #ddd' }};">
                        @if(auth()->user()->wallpaper == $key)
                            <div style="position:absolute; bottom:0; width:100%; background:rgba(204,0,0,0.8); color:white; font-size:10px; text-align:center; font-weight:bold;">Actual</div>
                        @endif
                    </div>
                </label>
                @endforeach
            </div>

            <h3 style="margin-bottom:15px; font-size:16px;">Avatar</h3>
            <div style="display:flex; gap:15px; margin-bottom:30px;">
                @foreach(['avatar1'=>'😀','avatar2'=>'😎','avatar3'=>'🤖','avatar4'=>'👾','avatar5'=>'🦊'] as $key=>$emoji)
                <label style="cursor:pointer;">
                    <input type="radio" name="avatar" value="{{ $key }}" {{ auth()->user()->avatar == $key ? 'checked' : '' }} style="display:none;" onchange="updateAv(this)">
                    <div id="av-{{ $key }}" style="width:65px; height:65px; font-size:35px; display:flex; align-items:center; justify-content:center; border-radius:5px; border: {{ auth()->user()->avatar == $key ? '4px solid #cc0000' : '2px solid #ddd' }};">
                        {{ $emoji }}
                    </div>
                </label>
                @endforeach
            </div>

            <button type="submit" style="background:#0078d7; color:white; border:none; padding:12px 30px; border-radius:5px; cursor:pointer; font-weight:bold;">Guardar cambios</button>
        </form>
    </div>

    <div style="position: absolute; bottom: 0; right: 0; left: 0; background: white; padding: 15px 25px; display: flex; justify-content: flex-end; border-top: 1px solid #eee;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <span style="font-size: 14px; color: #333;">Uso de disco</span>
            <div style="width: 200px; height: 22px; background: #eee; border: 1px solid #ccc; position: relative; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                <div style="position: absolute; left: 0; top: 0; height: 100%; width: {{ $porcentaje }}%; background: {{ $colorBarra }};"></div>
                <span style="position: relative; z-index: 10; font-size: 12px; font-weight: bold; color: #000;">{{ $porcentaje }} %</span>
            </div>
        </div>
    </div>
</div>

<script>
function updateWp(i) {
    document.querySelectorAll('[id^="wp-"]').forEach(e => e.style.border = '2px solid #ddd');
    document.getElementById('wp-' + i.value).style.border = '4px solid #cc0000';
}
function updateAv(i) {
    document.querySelectorAll('[id^="av-"]').forEach(e => e.style.border = '2px solid #ddd');
    document.getElementById('av-' + i.value).style.border = '4px solid #cc0000';
}
</script>
@endsection