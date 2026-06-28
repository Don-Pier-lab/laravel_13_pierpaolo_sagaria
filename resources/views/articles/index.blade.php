<x-layout>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Articoli</h1>
            <a href="{{ route('articles.create') }}" class="btn btn-primary">Nuovo articolo</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            @forelse ($articles as $article)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        @if ($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top" alt="{{ $article->title }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $article->title }}</h5>
                            <p class="card-text">{{ $article->subtitle }}</p>
                            <div class="mb-2">
                                @foreach ($article->tags as $tag)
                                    <span class="badge bg-secondary">{{ $tag->name }}</span>
                                @endforeach
                            </div>
                            <a href="{{ route('articles.show', $article) }}" class="btn btn-primary">Leggi</a>
                        </div>
                    </div>
                </div>
            @empty
                <p>Nessun articolo presente.</p>
            @endforelse
        </div>
    </div>
</x-layout>