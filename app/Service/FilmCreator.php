<?php

namespace App\Service;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class FilmCreator
{
    public function AddFilm(Request $request)
    {
        $request->validate([
           'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $film = new Film();
        $film->user_id = 1;
        $film->title = $request->name;
        $film->description = $request->description;

        if ($request->hasFile('photo'))
        {
            $path = $request->file('photo')->store('photo', 'public');
            $film->photo_link = $path;
        }
        $film->user_id = Auth::id();
        $film->global_id = 1;
        $film->save();

    }
}
