<?php

namespace App\Http\Controllers;

class Game
{
    public string $name;
    public string $icon;

    public function __construct(string $name, string $icon)
    {
        $this->name = $name;
        $this->icon = $icon;
    }
}

class juegoscontrolador
{
    public function index()
    {
        $games = [
            new Game('Tres en raya','⭕'),
            new Game('Snake','🐍'),
            new Game('Ajedrez','♟️'),
            new Game('Busca minas','💣'),
            new Game('Flappy bird','🐦'),
        ];

        return view('juegos', ['games' => $games]);
    }
}