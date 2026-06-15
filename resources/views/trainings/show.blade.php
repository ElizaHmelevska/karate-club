@extends('layouts.app')
@section('title', __('app.training_detail'))

@section('content')
<a href="{{ route('trainings.index') }}">← {{ __('app.back') }}</a>

<h1>{{ $training->starts_at->format('d.m.Y H:i') }} – {{ $training->ends_at->format('H:i') }}</h1>

<p><strong>{{ __('app.coach') }}:</strong>
    {{ $training->coach->name }} {{ $training->coach->surname }}
    @if($training->coach->rank)
        ({{ $training->coach->rank->name }})
    @endif
</p>

<p><strong>{{ __('app.location') }}:</strong>
    {{ $training->location->name }}, {{ $training->location->address }}
</p>

<div class="map-container">
    <iframe
        width="600"
        height="300"
        style="border:0; border-radius: 8px;"
        loading="lazy"
        allowfullscreen
        referrerpolicy="no-referrer-when-downgrade"
        title="{{ $training->location->name }}"
        src="https://maps.google.com/maps?q={{ urlencode($training->location->address) }}&output=embed">
    </iframe>
</div>

<p><strong>{{ __('app.registered_students') }}:</strong>
    {{ $training->students->count() }}
    @if($training->max_students)
        / {{ $training->max_students }}
    @endif
</p>

{{-- Register / cancel for students --}}
@auth
    @if(Auth::user()->isStudent())
        @if($isRegistered)
            <form method="POST" action="{{ route('registrations.destroy', $training) }}">
                @csrf @method('DELETE')
                <button type="submit">{{ __('app.cancel_registration') }}</button>
            </form>
        @elseif($training->hasSpace())
            <form method="POST" action="{{ route('registrations.store', $training) }}">
                @csrf
                <button type="submit">{{ __('app.register_for_training') }}</button>
            </form>
        @else
            <p>{{ __('app.training_full') }}</p>
        @endif
    @endif
@endauth

{{-- Edit button --}}
@can('update', $training)
    <a href="{{ route('trainings.edit', $training) }}">{{ __('app.edit_training') }}</a>
@endcan

{{-- Registered students list --}}
@can('update', $training)
    <a href="{{ route('registrations.index', $training) }}">{{ __('app.registered_students') }}</a>
@endcan

{{-- Delete button --}}
@can('delete', $training)
    <form method="POST" action="{{ route('trainings.destroy', $training) }}"
          onsubmit="return confirm('Dzēst šo treniņu?')">
        @csrf @method('DELETE')
        <button type="submit">{{ __('app.delete_training') }}</button>
    </form>
@endcan

@endsection