@extends('layouts.app')
@section('title', __('app.edit_training'))

@section('content')
<h1 class="mb-4">{{ __('app.edit_training') }}</h1>

<form method="POST" action="{{ route('trainings.update', $training) }}" class="col-md-6">
    @csrf @method('PUT')
    @include('trainings._form')

    <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
    <a href="{{ route('trainings.show', $training) }}" class="btn btn-secondary">{{ __('app.cancel') }}</a>
</form>
@endsection