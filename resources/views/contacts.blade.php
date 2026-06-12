<x-layout title="Contatti">
    <div class="movie-page">
        <h1 class="page-title">Contatta<span class="accent">ci</span></h1>
        <div class="container">

            @if (session('success'))
                <div class="alert alert-success text-center" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <form action="{{ route('contacts.send') }}" method="POST" class="bg-dark p-4 rounded">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label text-white">Nome</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label text-white">Email</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label text-white">Messaggio</label>
                            <textarea name="message" id="message" rows="5" class="form-control" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">Invia</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layout>