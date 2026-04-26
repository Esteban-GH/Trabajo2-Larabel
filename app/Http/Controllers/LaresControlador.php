<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Song;

class LaresControlador
{
    public function index()
    {
        $songs = Song::all();
        $misSongs = Auth::user()->songs->pluck('id')->toArray();
        $total = count($misSongs);

        return view('lares', compact('songs', 'misSongs', 'total'));
    }

    public function descargar(Request $request, Song $song)
    {
        $user = Auth::user();
        $total = $user->songs()->count();

        if ($total >= 3) {
            return redirect()->route('sinespacio');
        }

        $user->songs()->syncWithoutDetaching([$song->id]);

        return redirect()->route('lares');
    }
}