@extends('layout.layout')

@section('content')
<div class="app-window">
    <div class="app-titlebar">
        <span>Música</span>
        <form method="GET" action="{{ route('musica') }}" style="display:flex;gap:6px;">
            <input type="text" name="buscar" value="{{ $filter ?? '' }}" placeholder="Buscar"
                style="padding:4px 10px;border:1px solid #aaa;border-radius:3px;font-size:13px;width:180px;">
            <button type="submit"
                style="background:#1a5ca8;color:white;border:none;padding:4px 10px;border-radius:3px;cursor:pointer;">🔍</button>
        </form>
    </div>
    <table style="width:100%;border-collapse:collapse;font-size:14px;">
        <thead>
            <tr style="border-bottom:2px solid #ddd;">
                <th style="padding:10px 16px;text-align:left;width:40px;"></th>
                <th style="padding:10px 16px;text-align:left;">Título</th>
                <th style="padding:10px 16px;text-align:left;">Artista</th>
                <th style="padding:10px 16px;text-align:left;">Fecha de creación</th>
            </tr>
        </thead>
        <tbody>
            @forelse($songs as $song)
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:10px 16px;font-size:18px;">♪</td>
                <td style="padding:10px 16px;">{{ $song->title }}</td>
                <td style="padding:10px 16px;">{{ $song->artist }}</td>
                <td style="padding:10px 16px;">{{ $song->createdAt }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="padding:20px 16px;text-align:center;color:#888;">
                    No se encontraron canciones con "{{ $filter }}"
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection