<x-layout>
    <div class="container py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <article>
            <h1>{{ $article->title }}</h1>

            @if ($article->subtitle)
                <h2 class="text-muted h4">{{ $article->subtitle }}</h2>
            @endif

            <div class="my-3">
                @foreach ($article->tags as $tag)
                    <span class="badge bg-secondary">{{ $tag->name }}</span>
                @endforeach
            </div>

            @if ($article->image)
                <img src="{{ asset('storage/' . $article->image) }}" class="img-fluid mb-3" alt="{{ $article->title }}">
            @endif

            <p>{{ $article->body }}</p>

            <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning">Modifica</a>
            <a href="{{ route('articles.index') }}" class="btn btn-secondary">Torna agli articoli</a>
        </article>
    </div>
</x-layout>