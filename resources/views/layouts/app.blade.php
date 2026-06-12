<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Karate klubs')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav>
        <a href="{{ route('trainings.index') }}">Karate klubs</a>

        @auth
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>

            @if(auth()->user()->isCoach() || auth()->user()->isAdmin())
                <a href="{{ route('trainings.create') }}">Pievienot treniņu</a>
            @endif

            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.users.index') }}">Lietotāji</a>
            @endif

            <a href="{{ route('profile.show') }}">Profils</a>

            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit">Iziet</button>
            </form>
        @else
            <a href="{{ route('login') }}">Pieteikties</a>
            <a href="{{ route('register') }}">Reģistrēties</a>
        @endauth
    </nav>

    <main>
        @if(session('success'))
            <p style="color:green">{{ session('success') }}</p>
        @endif
        @if(session('error'))
            <p style="color:red">{{ session('error') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>