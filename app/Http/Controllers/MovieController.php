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
            'title' => 'required|min:2|max:255',
            'director' => 'required|min:2|max:255',
            'year' => 'required|integer|min:1888|max:2100',
            'plot' => 'required|min:10',
        ]);

        Movie::create($data);

        return redirect()->route('movie.list');
    }
}