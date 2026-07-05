@props(['title' => 'MarvelBlog'])
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-dark border-bottom" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('homepage') }}">MarvelBlog</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('homepage') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('aboutUs') }}">Chi siamo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contacts') }}">Contatti</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('movie.list') }}">Film</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('movie.create') }}">Aggiungi film</a>
                   </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            I nostri servizi
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('movie.list') }}">Tutti i nostri film</a></li>
                        </ul>
                    </li>
                    @guest
    <li class="nav-item">
        <a class="nav-link" href="{{ route('login') }}">Accedi</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('register') }}">Registrati</a>
    </li>
@endguest

@auth
    <li class="nav-item">
        <span class="nav-link">Ciao, {{ auth()->user()->name }}</span>
    </li>
    <li class="nav-item">
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="nav-link btn btn-link">Logout</button>
        </form>
    </li>
    <li class="nav-item"><a class="nav-link" href="{{ route('articles.index') }}">Blog</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('articles.create') }}">Nuovo articolo</a></li>
<li class="nav-item"><a class="nav-link" href="{{ route('tags.create') }}">Nuovo tag</a></li>
@endauth
                </ul>
            </div>
        </div>
    </nav>

    {{ $slot }}
</body>
</html>