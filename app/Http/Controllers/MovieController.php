<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function movieList()
    {
        $movies = Movie::all();
        return view('movie.movies', ['movies' => $movies]);
    }

    public function movieDetail($id)
    {
        $movie = Movie::findOrFail($id);
        return view('movie.movie-detail', ['movie' => $movie]);
    }

    public function create()
    {
        return view('movie.create');
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'title' => ['required', 'string', 'min:2', 'max:255'],
        'director' => ['required', 'string', 'min:2', 'max:255'],
        'year' => ['required', 'integer', 'min:1888', 'max:2100'],
        'plot' => ['required', 'string', 'min:10'],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ], [
        'title.required' => 'Il titolo è obbligatorio.',
        'title.min' => 'Il titolo deve avere almeno 2 caratteri.',
        'director.required' => 'Il regista è obbligatorio.',
        'year.required' => 'L\'anno è obbligatorio.',
        'year.integer' => 'L\'anno deve essere un numero.',
        'plot.required' => 'La trama è obbligatoria.',
        'plot.min' => 'La trama deve avere almeno 10 caratteri.',
        'image.image' => 'Il file deve essere un\'immagine.',
        'image.mimes' => 'Formati ammessi: jpg, jpeg, png, webp.',
        'image.max' => 'L\'immagine non può superare i 2 MB.',
    ]);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('movies', 'public');
    }

    Movie::create($data);

    return redirect()->route('movie.list');
}
public function edit($id)
{
    $movie = Movie::findOrFail($id);
    return view('movie.edit', ['movie' => $movie]);
}

public function update(Request $request, $id)
{
    $movie = Movie::findOrFail($id);

    $data = $request->validate([
        'title' => ['required', 'string', 'min:2', 'max:255'],
        'director' => ['required', 'string', 'min:2', 'max:255'],
        'year' => ['required', 'integer', 'min:1888', 'max:2100'],
        'plot' => ['required', 'string', 'min:10'],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('movies', 'public');
        }

        $data['user_id'] = auth()->id();

        Movie::create($data);

        return redirect()->route('movie.list');
    
}

public function destroy($id)
{
    $movie = Movie::findOrFail($id);
    $movie->delete();

    return redirect()->route('movie.list');
}
}