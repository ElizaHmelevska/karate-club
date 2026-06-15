@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')
@section('title', __('app.edit_profile'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h1 class="mb-4">{{ __('app.edit_profile') }}</h1>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">{{ __('app.name') }}</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('app.surname') }}</label>
                <input type="text" name="surname" class="form-control" value="{{ old('surname', $user->surname) }}" required>
                @error('surname')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('app.email') }}</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('app.gender') }}</label>
                <select name="gender" class="form-select">
                    <option value="">— nav norādīts —</option>
                    <option value="Vīrietis" @selected(old('gender', $user->gender) === 'Vīrietis')>{{ __('app.male') }}</option>
                    <option value="Sieviete" @selected(old('gender', $user->gender) === 'Sieviete')>{{ __('app.female') }}</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('app.birth_year') }}</label>
                <input type="number" name="birth_year" class="form-control" min="1900" max="{{ date('Y') }}"
                       value="{{ old('birth_year', $user->birth_year) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('app.profile_photo') }}</label>
                @if($user->photo_path)
                    <div class="mb-2">
                        <img src="{{ Storage::url($user->photo_path) }}" alt="foto"
                             class="rounded-circle" style="width:60px;height:60px;object-fit:cover">
                    </div>
                @endif
                <input type="file" name="photo" class="form-control" accept="image/*">
                <div class="form-text">JPG, PNG, WEBP — maks. 2MB</div>
                @error('photo')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
            <a href="{{ route('profile.show') }}" class="btn btn-secondary">{{ __('app.cancel') }}</a>
        </form>
    </div>
</div>
@endsection