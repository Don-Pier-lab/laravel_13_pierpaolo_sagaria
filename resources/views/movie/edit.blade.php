<x-layout>
    <div class="container py-4">
        <h1>Modifica film</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('movie.update', $movie->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="title" class="form-label">Titolo</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $movie->title) }}">
            </div>
            <div class="mb-3">
                <label for="director" class="form-label">Regista</label>
                <input type="text" name="director" id="director" class="form-control" value="{{ old('director', $movie->director) }}">
            </div>
            <div class="mb-3">
                <label for="year" class="form-label">Anno</label>
                <input type="number" name="year" id="year" class="form-control" value="{{ old('year', $movie->year) }}">
            </div>
            <div class="mb-3">
                <label for="plot" class="form-label">Trama</label>
                <textarea name="plot" id="plot" rows="5" class="form-control">{{ old('plot', $movie->plot) }}</textarea>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Nuova immagine (facoltativa)</label>
                <input type="file" name="image" id="image" class="form-control">
            </div>
            <button type="submit" class="btn btn-success">Salva modifiche</button>
        </form>
    </div>
</x-layout>