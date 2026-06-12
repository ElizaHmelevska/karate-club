@extends('layouts.app')
@section('title', __('app.edit_training'))

@section('content')
<h1>{{ __('app.edit_training') }}</h1>

<form method="POST" action="{{ route('trainings.update', $training) }}">
    @csrf @method('PUT')
    @include('trainings._form')
    <button type="submit">{{ __('app.save') }}</button>
    <a href="{{ route('trainings.show', $training) }}">{{ __('app.cancel') }}</a>
</form>
@endsection