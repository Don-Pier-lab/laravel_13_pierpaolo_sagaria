@props(['movie'])
<div class="col-12 col-md-6 col-lg-3">
    <div class="card movie-card h-100">
        @if ($movie->image)
            <img src="{{ asset('storage/' . $movie->image) }}" class="card-img-top" alt="{{ $movie->title }}">
        @endif
        <div class="card-body">
            <h5 class="card-title">{{ $movie->title }}</h5>
            <p class="card-text mb-1">{{ $movie->director }}</p>
            <p class="card-text"><small class="text-muted">{{ $movie->year }}</small></p>
            <a href="{{ route('movie.detail', $movie->id) }}" class="btn btn-danger">Leggi di più</a>
        </div>
    </div>
</div>