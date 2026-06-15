@extends('layouts.app')
@section('title', __('app.login_title'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <h1 class="mb-4">{{ __('app.login_title') }}</h1>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">{{ __('app.email') }}</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('app.password') }}</label>
                <input type="password" name="password" class="form-control" required>
                @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-primary">{{ __('app.login') }}</button>
        </form>

        <p class="mt-3">{{ __('app.no_account') }} <a href="{{ route('register') }}">{{ __('app.register') }}</a></p>
    </div>
</div>
@endsection