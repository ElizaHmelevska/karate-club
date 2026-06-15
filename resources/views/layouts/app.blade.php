<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Karate kluba pārvaldības sistēma">
    <title>@yield('title', 'Karate klubs')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('trainings.index') }}">🥋 Karate Club</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('trainings.index') }}">{{ __('app.trainings') }}</a>
                    </li>

                    @auth
                        @can('create', App\Models\Training::class)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('trainings.create') }}">{{ __('app.add_training') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('students.index') }}">{{ __('app.students') }}</a>
                            </li>
                        @endcan

                        @if(Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.users.index') }}">{{ __('app.admin_panel') }}</a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <ul class="navbar-nav align-items-lg-center">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('profile.show') }}">{{ Auth::user()->name }}</a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm ms-2">{{ __('app.logout') }}</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm ms-2" href="{{ route('register') }}">{{ __('app.register') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-light btn-sm ms-2" href="{{ route('login') }}">{{ __('app.login') }}</a>
                        </li>
                    @endauth

                    <li class="nav-item ms-3 d-flex align-items-center">
                        <a class="nav-link d-inline px-1 {{ app()->getLocale() === 'lv' ? 'fw-bold text-decoration-underline' : '' }}" href="{{ route('language.switch', 'lv') }}">LV</a>
                        <span class="text-secondary">|</span>
                        <a class="nav-link d-inline px-1 {{ app()->getLocale() === 'en' ? 'fw-bold text-decoration-underline' : '' }}" href="{{ route('language.switch', 'en') }}">EN</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>