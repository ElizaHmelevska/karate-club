@extends('layouts.app')
@section('title', __('app.register_title'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h1 class="mb-4">{{ __('app.register_title') }}</h1>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">{{ __('app.name') }}</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('app.surname') }}</label>
                <input type="text" name="surname" class="form-control" value="{{ old('surname') }}" required>
                @error('surname')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('app.email') }}</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('app.password') }}</label>
                <input type="password" name="password" class="form-control" required>
                @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('app.confirm_password') }}</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('app.gender') }}</label>
                <select name="gender" class="form-select">
                    <option value="">{{ __('app.not_specified') }}</option>
                    <option value="Vīrietis" @selected(old('gender') === 'Vīrietis')>{{ __('app.male') }}</option>
                    <option value="Sieviete" @selected(old('gender') === 'Sieviete')>{{ __('app.female') }}</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('app.birth_year') }}</label>
                <input type="number" name="birth_year" class="form-control" min="1900" max="{{ date('Y') }}" value="{{ old('birth_year') }}">
            </div>

            <button type="submit" class="btn btn-primary">{{ __('app.register') }}</button>
        </form>

        <p class="mt-3">{{ __('app.have_account') }} <a href="{{ route('login') }}">{{ __('app.login') }}</a></p>
    </div>
</div>
@endsection