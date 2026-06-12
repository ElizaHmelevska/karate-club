@extends('layouts.app')
@section('title', 'Reģistrācija')

@section('content')
<h1>Reģistrācija</h1>

<form method="POST" action="{{ route('register.store') }}">
    @csrf

    <label>Vārds
        <input type="text" name="name" value="{{ old('name') }}" required>
    </label>
    @error('name')<span>{{ $message }}</span>@enderror

    <label>Uzvārds
        <input type="text" name="surname" value="{{ old('surname') }}" required>
    </label>
    @error('surname')<span>{{ $message }}</span>@enderror

    <label>E-pasts
        <input type="email" name="email" value="{{ old('email') }}" required>
    </label>
    @error('email')<span>{{ $message }}</span>@enderror

    <label>Parole
        <input type="password" name="password" required>
    </label>
    @error('password')<span>{{ $message }}</span>@enderror

    <label>Apstiprināt paroli
        <input type="password" name="password_confirmation" required>
    </label>

    <label>Dzimums
        <select name="gender">
            <option value="">— nav norādīts —</option>
            <option value="Vīrietis" @selected(old('gender') === 'Vīrietis')>Vīrietis</option>
            <option value="Sieviete" @selected(old('gender') === 'Sieviete')>Sieviete</option>
        </select>
    </label>

    <label>Dzimšanas gads
        <input type="number" name="birth_year" value="{{ old('birth_year') }}" min="1900" max="{{ date('Y') }}">
    </label>

    <button type="submit">Reģistrēties</button>
</form>

<p>Jau ir konts? <a href="{{ route('login') }}">Pieteikties</a></p>
@endsection