@extends('layout.layout')

@section('content')
<div class="app-window">
    <div class="app-titlebar">
        <span>⬇ Lares Downloads</span>
        <a href="{{ route('desktop') }}" class="cerrar">✕</a>
    </div>
    <table style="width:100%;border-collapse:collapse;font-size:14px;">
        <thead>
            <tr style="border-bottom:2px solid #ddd;">
                <th style="padding:10px 16px;text-align:left;width:40px;"></th>
                <th style="padding:10px 16px;text-align:left;">Título</th>
                <th style="padding:10px 16px;text-align:left;">Artista</th>
                <th style="padding:10px 16px;text-align:left;">Fecha</th>
                <th style="padding:10px 16px;text-align:center;">Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach($songs as $song)
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:10px 16px;font-size:18px;">♪</td>
                <td style="padding:10px 16px;">{{ $song->title }}</td>
                <td style="padding:10px 16px;">{{ $song->artist }}</td>
                <td style="padding:10px 16px;">{{ $song->created_at_display }}</td>
                <td style="padding:10px 16px;text-align:center;">
                    @if(in_array($song->id, $misSongs))
                        <span style="color:green;font-size:18px;">✔</span>
                    @else
                        <form method="POST" action="{{ route('lares.descargar', $song->id) }}">
                            @csrf
                            <button type="submit"
                                style="background:#0078d7;color:white;border:none;padding:5px 12px;border-radius:3px;cursor:pointer;font-size:13px;">
                                ⬇ Obtener
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection