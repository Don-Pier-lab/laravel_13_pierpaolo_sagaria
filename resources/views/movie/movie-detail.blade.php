<x-layout :title="'Dettagli: ' . $movie->title">
    <div class="movie-page">
        <h1 class="page-title">Dettagli del film: <span class="accent">{{ $movie->title }}</span></h1>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 detail-text">
                    <h3>Titolo: {{ $movie->title }}</h3>
                    <h4>Regista: {{ $movie->director }}</h4>
                    <p>Anno: {{ $movie->year }}</p>
                    @if ($movie->user)
    <p class="text-muted">Aggiunto da: {{ $movie->user->name }}</p>
@endif
                    <p class="mt-4">{{ $movie->plot }}</p>
                    <a href="{{ route('movie.list') }}" class="btn btn-danger mt-3">Torna ai film</a>
                    <a href="{{ route('movie.edit', $movie->id) }}" class="btn btn-warning mt-3">Modifica</a>

<form action="{{ route('movie.destroy', $movie->id) }}" method="POST" class="d-inline mt-3" onsubmit="return confirm('Sei sicuro di voler eliminare questo film?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger">Elimina</button>
</form>
                </div>
            </div>
        </div>
    </div>
</x-layout>