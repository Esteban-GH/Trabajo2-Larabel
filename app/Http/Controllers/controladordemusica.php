<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Song
{
    public string $title;
    public string $artist;
    public string $createdAt;

    public function __construct(string $title, string $artist, string $createdAt)
    {
        $this->title     = $title;
        $this->artist    = $artist;
        $this->createdAt = $createdAt;
    }
}

class controladordemusica
{
    public function index(Request $request)
    {
        $songs = [
            new Song('Bliss',                   'Muse',        '2001-09-17 00:00'),
            new Song('Bohemian Rhapsody',        'Queen',       '1975-10-31 00:00'),
            new Song('Smells Like Teen Spirit',  'Nirvana',     '1991-09-10 00:00'),
            new Song('Losing My Religion',       'R.E.M.',      '1991-03-12 00:00'),
            new Song('Black Hole Sun',           'Soundgarden', '1994-06-21 00:00'),
            new Song('Wonderwall',               'Oasis',       '1995-10-30 00:00'),
        ];

        $filter = $request->query('buscar');

        if ($filter) {
            $songs = array_filter($songs, function ($song) use ($filter) {
                return stripos($song->title, $filter) !== false;
            });
        }

        return view('musica', ['songs' => $songs, 'filter' => $filter]);
    }
}