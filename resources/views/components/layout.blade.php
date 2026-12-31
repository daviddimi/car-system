@props(['title' => 'Система за автомобили'])

<!DOCTYPE html>
<html lang="bg">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Sofia+Sans:wght@400;700;800&family=Sofia+Sans+Condensed:wght@800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>

<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand site-nav" data-bs-theme="dark">
        <div class="container flex-wrap">
            <a class="navbar-brand" href="{{ route('home') }}">Система за автомобили</a>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="{{ route('home') }}">Начало</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('cars.*') ? 'active' : '' }}"
                        href="{{ route('cars.index') }}">Автомобили</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                @auth
                    <!-- това го виждаме само ако сме се логнали -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}"
                            href="{{ route('admin.dashboard') }}">Админ панел</a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link">Изход
                                ({{ auth()->user()->name }})</button>
                        </form>
                    </li>
                @else
                    <!-- това го виждаме само ако не сме се логнали -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Вход</a>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>

    {{ $hero ?? '' }}

    <main class="container py-4 flex-grow-1">
        <!-- ако получим success известие ни се приказва зелено поле-->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        {{ $slot }}
    </main>

    <footer class="text-center text-muted py-3 border-top">
        Система за автомобили &copy; {{ date('Y') }}
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
