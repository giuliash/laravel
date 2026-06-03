@extends('layouts.app')

@section('content')

<div class="hero">
    <h1>Scopri i Migliori Film 🎥</h1>
    <p>Catalogo moderno con tracking dei film già visti</p>
</div>

<div class="movies-grid">
    @foreach($movies as $movie)

    <div class="movie-card">
        <img src="{{ $movie->image }}" alt="{{ $movie->title }}">

        <div class="movie-info">
            <h3>{{ $movie->title }}</h3>

            <p><strong>Autore:</strong> {{ $movie->author }}</p>
            <p><strong>Genere:</strong> {{ $movie->genre }}</p>
            <p class="rating">⭐ {{ $movie->rating }}</p>

            @auth
                <form action="{{ route('movies.watched', $movie) }}" method="POST">
                    @csrf

                    @if(in_array($movie->id, $watched))
                        <button class="watched-btn">✔ Già visto</button>
                    @else
                        <button class="watch-btn">Segna come visto</button>
                    @endif
                </form>
            @endauth
        </div>
    </div>

    @endforeach
</div>

@endsection