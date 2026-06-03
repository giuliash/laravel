<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MovieController extends Controller
{
    public function index(){
        $movies = Movie::all();

         $watched = auth()->check()
             ? auth()->user()->watchedMovies->pluck('id')->toArray()
             : [];

            return view('movies.index', compact('movies', 'watched'));
    }

    public function account()
    {
        $movies = auth()->user()->watchedMovies;

        return view('movies.account', compact('movies'));
    }

    public function toggleWatched(Movie $movie)
    {
        $user = auth()->user();

        if ($user->watchedMovies->contains($movie->id)) {
            $user->watchedMovies()->detach($movie->id);
        } else {
            $user->watchedMovies()->attach($movie->id);
        }

        return back();
    }
}