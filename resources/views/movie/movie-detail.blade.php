<x-layout :title="'Dettagli: ' . $movie->title">
    <div class="movie-page">
        <h1 class="page-title">Dettagli del film: <span class="accent">{{ $movie->title }}</span></h1>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 detail-text">
                    <h3>Titolo: {{ $movie->title }}</h3>
                    <h4>Regista: {{ $movie->director }}</h4>
                    <p>Anno: {{ $movie->year }}</p>
                    <p class="mt-4">{{ $movie->plot }}</p>
                    <a href="{{ route('movie.list') }}" class="btn btn-danger mt-3">Torna ai film</a>
                </div>
            </div>
        </div>
    </div>
</x-layout>