<x-layout title="I nostri film">
    <div class="movie-page">
        <h1 class="page-title">Tutti i nostri <span class="accent">film</span></h1>
        <div class="container">
            <div class="row g-4">
                @foreach ($movies as $movie)
                    <x-movie-card :movie="$movie" />
                @endforeach
            </div>
        </div>
    </div>
</x-layout>