@extends('layouts.app')

@section('content')

<div class="hero">
    <h1>I Miei Film Visti 🎬</h1>
    <p>Tutti i film che hai salvato</p>
</div>

@if($movies->count() > 0)

<div class="movies-grid">

    @foreach($movies as $movie)

    <div class="movie-card">

        <img src="{{ $movie->image }}" alt="{{ $movie->title }}">

        <div class="movie-info">

            <h3>{{ $movie->title }}</h3>

            <p><strong>Autore:</strong> {{ $movie->author }}</p>

            <p><strong>Genere:</strong> {{ $movie->genre }}</p>

            <p class="rating">⭐ {{ $movie->rating }}</p>

            <form action="{{ route('movies.watched', $movie) }}" method="POST">
                @csrf

                <button class="watched-btn">
                    ✔ Già visto
                </button>
            </form>

        </div>

    </div>

    @endforeach

</div>

@else

<div class="auth-container">

    <div class="auth-card">

        <h2>Nessun film visto 😢</h2>

        <p style="margin-top:15px;">
            Vai nella home e salva qualche film.
        </p>

    </div>

</div>

@endif

@endsection