<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Karate klubs')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav>
        <a href="{{ route('trainings.index') }}">Karate Club</a>

        {{-- Language switcher --}}
        <a href="{{ route('language.switch', 'lv') }}" @if(app()->getLocale() === 'lv') style="font-weight:bold" @endif>LV</a>
        |
        <a href="{{ route('language.switch', 'en') }}" @if(app()->getLocale() === 'en') style="font-weight:bold" @endif>EN</a>

        @auth
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>

            @can('create', App\Models\Training::class)
            <a href="{{ route('trainings.create') }}">{{ __('app.add_training') }}</a>
            @endcan

            @can('create', App\Models\Training::class)
            <a href="{{ route('students.index') }}">{{ __('app.students') }}</a>
            @endcan

            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.users.index') }}">{{ __('app.users') }}</a>
            @endif

            <a href="{{ route('profile.show') }}">{{ __('app.profile') }}</a>

            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit">{{ __('app.logout') }}</button>
            </form>
        @else
            <a href="{{ route('login') }}">{{ __('app.login') }}</a>
            <a href="{{ route('register') }}">{{ __('app.register') }}</a>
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