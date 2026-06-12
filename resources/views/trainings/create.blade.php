@extends('layouts.app')
@section('title', __('app.add_training'))

@section('content')
<h1>{{ __('app.add_training') }}</h1>

<form method="POST" action="{{ route('trainings.store') }}">
    @csrf
    @include('trainings._form')
    <button type="submit">{{ __('app.save') }}</button>
    <a href="{{ route('trainings.index') }}">{{ __('app.cancel') }}</a>
</form>
@endsection