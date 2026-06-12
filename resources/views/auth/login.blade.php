@extends('layouts.app')
@section('title', 'Pieteikšanās')

@section('content')
<h1>Pieteikšanās</h1>

<form method="POST" action="{{ route('login.store') }}">
    @csrf

    <label>E-pasts
        <input type="email" name="email" value="{{ old('email') }}" required autofocus>
    </label>
    @error('email')<span>{{ $message }}</span>@enderror

    <label>Parole
        <input type="password" name="password" required>
    </label>
    @error('password')<span>{{ $message }}</span>@enderror

    <label>
        <input type="checkbox" name="remember"> Atcerēties mani
    </label>

    <button type="submit">Pieteikties</button>
</form>

<p>Nav konta? <a href="{{ route('register') }}">Reģistrēties</a></p>
@endsection