@extends('layout.layout')

@section('content')
    <div class="desktop-icons">
        <a href="{{ route('musica') }}" class="desktop-icon">
            <div class="icon-box">♪</div>
            <span>Música</span>
        </a>
        <br>
        <a href="{{ route('juegos') }}" class="desktop-icon">
            <div class="icon-box">♞</div>
            <span>Juegos</span>
        </a>
    </div>
@endsection