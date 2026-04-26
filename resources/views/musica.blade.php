@extends('layout.layout')

@section('content')
<div class="app-window">
    <div class="app-titlebar">
        <span>♪ Música</span>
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
            @forelse($songs as $song)
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:10px 16px;font-size:18px;">♪</td>
                <td style="padding:10px 16px;">{{ $song->title }}</td>
                <td style="padding:10px 16px;">{{ $song->artist }}</td>
                <td style="padding:10px 16px;">{{ $song->created_at_display }}</td>
                <td style="padding:10px 16px;text-align:center;">
                    <form method="POST" action="{{ route('musica.eliminar', $song->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            style="background:#e81123;color:white;border:none;padding:5px 12px;border-radius:3px;cursor:pointer;font-size:13px;">
                            🗑 Eliminar
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding:20px 16px;text-align:center;color:#888;">
                    No tienes canciones. Ve a <a href="{{ route('lares') }}">Lares Downloads</a> para obtener algunas.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection