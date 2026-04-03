@extends('layout.layout')

@section('content')
<div class="app-window">
    <div class="app-titlebar">Juegos</div>
    <div style="padding:20px;display:flex;flex-wrap:wrap;gap:20px;">

        @foreach($games as $game)
        <div style="display:flex;flex-direction:column;align-items:center;width:90px;">
            <div style="font-size:40px;margin-bottom:6px;">{{ $game->icon }}</div>
            <span style="font-size:12px;text-align:center;font-weight:bold;">{{ $game->name }}</span>
        </div>
        @endforeach

    </div>
</div>
@endsection