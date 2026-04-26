<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanelControlador
{
    public function index()
    {
        return view('panel');
    }

    public function guardar(Request $request)
    {
        $user = Auth::user();

        if ($request->has('wallpaper')) {
            $user->wallpaper = $request->wallpaper;
        }
        if ($request->has('avatar')) {
            $user->avatar = $request->avatar;
        }

        $user->save();

        return redirect()->route('panel');
    }
}