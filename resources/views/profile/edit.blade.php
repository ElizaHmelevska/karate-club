@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')
@section('title', __('app.edit_profile'))

@section('content')
<h1>{{ __('app.edit_profile') }}</h1>

{{-- enctype is required for file upload --}}
<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <label>{{ __('app.name') }}
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
    </label>
    @error('name')<span>{{ $message }}</span>@enderror

    <label>{{ __('app.surname') }}
        <input type="text" name="surname" value="{{ old('surname', $user->surname) }}" required>
    </label>
    @error('surname')<span>{{ $message }}</span>@enderror

    <label>{{ __('app.email') }}
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
    </label>
    @error('email')<span>{{ $message }}</span>@enderror

    <label>{{ __('app.gender') }}
        <select name="gender">
            <option value="">— nav norādīts —</option>
            <option value="Vīrietis" @selected(old('gender', $user->gender) === 'Vīrietis')>{{ __('app.male') }}</option>
            <option value="Sieviete" @selected(old('gender', $user->gender) === 'Sieviete')>{{ __('app.female') }}</option>
        </select>
    </label>

    <label>{{ __('app.birth_year') }}
        <input type="number" name="birth_year" min="1900" max="{{ date('Y') }}"
               value="{{ old('birth_year', $user->birth_year) }}">
    </label>

    {{-- Photo upload (advanced feature ②) --}}
    <label>{{ __('app.profile_photo') }}
        @if($user->photo_path)
            <img src="{{ Storage::url($user->photo_path) }}"
                 alt="foto" style="width:60px;height:60px;object-fit:cover;border-radius:50%">
        @endif
        <input type="file" name="photo" accept="image/*">
        <small>JPG, PNG, WEBP — maks. 2MB</small>
    </label>
    @error('photo')<span>{{ $message }}</span>@enderror

    <button type="submit">{{ __('app.save') }}</button>
    <a href="{{ route('profile.show') }}">{{ __('app.cancel') }}</a>
</form>
@endsection