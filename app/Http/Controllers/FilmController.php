<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Film;

class FilmController extends Controller
{
    public function index()
    {
        return view('films.index', [
            'filmList' => Film::all(),
        ]);
    }

    public function create()
    {
        return view('films.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'deskripsi' => ['required', 'max:255'],
        ]);

        Film::create($data);
        return redirect()->route('films');
    }
    public function edit(string $id)
    {
        return view('films.edit');
    }

    public function show(string $id)
    {
        return 'Detail film '.$id;
    }

}
