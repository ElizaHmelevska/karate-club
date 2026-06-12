@extends('layouts.app')
@section('title', __('app.training_list'))

@section('content')
<h1>{{ __('app.training_list') }}</h1>

{{-- Filter form --}}
<form method="GET" action="{{ route('trainings.index') }}">
    <select name="location_id">
        <option value="">{{ __('app.all_locations') }}</option>
        @foreach($locations as $loc)
            <option value="{{ $loc->id }}" @selected(request('location_id') == $loc->id)>
                {{ $loc->name }}
            </option>
        @endforeach
    </select>

    <select name="coach_id">
        <option value="">{{ __('app.all_coaches') }}</option>
        @foreach($coaches as $coach)
            <option value="{{ $coach->id }}" @selected(request('coach_id') == $coach->id)>
                {{ $coach->name }} {{ $coach->surname }}
            </option>
        @endforeach
    </select>

    <input type="date" name="date" value="{{ request('date') }}">

    <button type="submit">{{ __('app.filter') }}</button>
    <a href="{{ route('trainings.index') }}">{{ __('app.clear_filters') }}</a>
</form>

{{-- Training list --}}
<div id="trainings-list">
    @forelse($trainings as $training)
        <div>
            <h3>
                <a href="{{ route('trainings.show', $training) }}">
                    {{ $training->starts_at->format('d.m.Y') }}
                    {{ $training->starts_at->format('H:i') }}–{{ $training->ends_at->format('H:i') }}
                </a>
            </h3>
            <p>{{ __('app.coach') }}: {{ $training->coach->name }} {{ $training->coach->surname }}</p>
            <p>{{ __('app.location') }}: {{ $training->location->name }}</p>
            <p>
                @if($training->max_students)
                    {{ $training->registrations->count() }}/{{ $training->max_students }}
                    @if(!$training->hasSpace())
                        <strong>{{ __('app.full') }}</strong>
                    @endif
                @endif
            </p>
            <a href="{{ route('trainings.show', $training) }}">→</a>
        </div>
    @empty
        <p>{{ __('app.no_trainings') }}</p>
    @endforelse
</div>
@endsection