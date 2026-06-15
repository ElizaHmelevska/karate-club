@extends('layouts.app')
@section('title', __('app.add_training'))

@section('content')
<h1 class="mb-4">{{ __('app.add_training') }}</h1>

<form method="POST" action="{{ route('trainings.store') }}" class="col-md-6">
    @csrf
    @include('trainings._form')

    <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
    <a href="{{ route('trainings.index') }}" class="btn btn-secondary">{{ __('app.cancel') }}</a>
</form>
@endsection