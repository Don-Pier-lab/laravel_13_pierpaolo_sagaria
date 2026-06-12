<x-layout :title="'Dettagli: ' . $movie['title']">
    <div class="movie-page">
        <h1 class="page-title">Dettagli del film: <span class="accent">{{ $movie['title'] }}</span></h1>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-lg-6 detail-text">
                    <h3>Titolo: {{ $movie['title'] }}</h3>
                    <h4>Regista: {{ $movie['director'] }}</h4>
                    <p>Genere: {{ $movie['genre'] }}</p>
                    <p>Anno: {{ $movie['year'] }}</p>
                    <p class="mt-4">{{ $movie['plot'] }}</p>
                    <a href="{{ route('movies') }}" class="btn btn-danger mt-3">Torna ai film</a>
                </div>
                <div class="col-12 col-lg-6 text-center">
                    <img src="{{ asset('media/' . $movie['image']) }}" class="detail-poster" alt="{{ $movie['title'] }}">
                </div>
            </div>
        </div>
    </div>
</x-layout>