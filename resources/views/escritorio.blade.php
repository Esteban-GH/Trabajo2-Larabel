@extends('layout.layout')

@section('content')
    <div class="desktop-icons">
        <a href="{{ route('lares') }}" class="desktop-icon">
            <div class="icon-box">⬇</div>
            <span>Lares</span>
        </a>
        <br>
        <a href="{{ route('musica') }}" class="desktop-icon">
            <div class="icon-box">♪</div>
            <span>Música</span>
        </a>
        <br>
        <a href="{{ route('juegos') }}" class="desktop-icon">
            <div class="icon-box">♞</div>
            <span>Juegos</span>
        </a>
        <br>
        <a href="{{ route('panel') }}" class="desktop-icon">
            <div class="icon-box">⚙</div>
            <span>Panel</span>
        </a>
    </div>
@endsection