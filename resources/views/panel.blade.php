@extends('layout.layout')

@section('content')
<div class="app-window">
    <div class="app-titlebar">
        <span>⚙ Panel de Control</span>
        <a href="{{ route('desktop') }}" class="cerrar">✕</a>
    </div>
    <div style="padding:20px;">
        <form method="POST" action="{{ route('panel.guardar') }}">
            @csrf

            <h3 style="margin-bottom:12px;font-size:14px;color:#333;">🖼 Wallpaper</h3>
            <div style="display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap;">
                @foreach(['wallpaper1','wallpaper2','wallpaper3','wallpaper4','wallpaper5'] as $key)
                <label style="cursor:pointer;text-align:center;">
                    <input type="radio" name="wallpaper" value="{{ $key }}"
                        {{ auth()->user()->wallpaper == $key ? 'checked' : '' }}
                        style="display:none;" onchange="marcarWallpaper(this)">
                    <div id="wp-{{ $key }}" style="
                        width:80px;height:50px;border-radius:4px;
                        background-image:url('/wallpapers/{{ $key }}.jpg');
                        background-size:cover;background-position:center;
                        border: {{ auth()->user()->wallpaper == $key ? '3px solid black' : '3px solid transparent' }};">
                    </div>
                </label>
                @endforeach
            </div>

            <h3 style="margin-bottom:12px;font-size:14px;color:#333;">👤 Avatar</h3>
            <div style="display:flex;gap:12px;margin-bottom:24px;flex-wrap:wrap;">
                @foreach(['avatar1'=>'😀','avatar2'=>'😎','avatar3'=>'🤖','avatar4'=>'👾','avatar5'=>'🦊'] as $key=>$emoji)
                <label style="cursor:pointer;text-align:center;">
                    <input type="radio" name="avatar" value="{{ $key }}"
                        {{ auth()->user()->avatar == $key ? 'checked' : '' }}
                        style="display:none;" onchange="marcarAvatar(this)">
                    <div id="av-{{ $key }}" style="width:50px;height:50px;font-size:28px;display:flex;align-items:center;justify-content:center;
                        border-radius:50%;border: {{ auth()->user()->avatar == $key ? '3px solid #0078d7' : '3px solid #ddd' }};">
                        {{ $emoji }}
                    </div>
                </label>
                @endforeach
            </div>

            <button type="submit"
                style="background:#0078d7;color:white;border:none;padding:8px 20px;border-radius:4px;cursor:pointer;font-size:14px;">
                💾 Guardar cambios
            </button>
        </form>
    </div>
</div>

<script>
function marcarWallpaper(input) {
    document.querySelectorAll('[id^="wp-"]').forEach(el => {
        el.style.border = '3px solid transparent';
    });
    document.getElementById('wp-' + input.value).style.border = '3px solid black';
}

function marcarAvatar(input) {
    document.querySelectorAll('[id^="av-"]').forEach(el => {
        el.style.border = '3px solid #ddd';
    });
    document.getElementById('av-' + input.value).style.border = '3px solid #0078d7';
}
</script>
@endsection