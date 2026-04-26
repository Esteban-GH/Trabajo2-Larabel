<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Song;

class controladordemusica
{
    public function index()
    {
        $songs = Auth::user()->songs;
        $total = $songs->count();
        return view('musica', compact('songs', 'total'));
    }

    public function eliminar(Song $song)
    {
        Auth::user()->songs()->detach($song->id);
        return redirect()->route('musica');
    }
}