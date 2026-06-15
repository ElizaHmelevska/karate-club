@extends('layouts.app')
@section('title', __('app.training_detail'))

@section('content')
<a href="{{ route('trainings.index') }}" class="btn btn-link mb-3 ps-0">← {{ __('app.back') }}</a>

<div class="row g-4">
    <div class="col-md-6">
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

        <p><strong>{{ __('app.registered_students') }}:</strong>
            {{ $training->students->count() }}
            @if($training->max_students)
                / {{ $training->max_students }}
            @endif
        </p>

        <div class="d-flex flex-wrap gap-2 mt-3">
            @auth
                @if(Auth::user()->isStudent())
                    @if($isRegistered)
                        <form method="POST" action="{{ route('registrations.destroy', $training) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">{{ __('app.cancel_registration') }}</button>
                        </form>
                    @elseif($training->hasSpace())
                        <form method="POST" action="{{ route('registrations.store', $training) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary">{{ __('app.register_for_training') }}</button>
                        </form>
                    @else
                        <span class="badge bg-danger align-self-center">{{ __('app.training_full') }}</span>
                    @endif
                @endif

                @can('update', $training)
                    <a href="{{ route('trainings.edit', $training) }}" class="btn btn-outline-primary">{{ __('app.edit_training') }}</a>
                    <a href="{{ route('registrations.index', $training) }}" class="btn btn-outline-secondary">{{ __('app.registered_students') }}</a>
                @endcan

                @can('delete', $training)
                    <form method="POST" action="{{ route('trainings.destroy', $training) }}" onsubmit="return confirm('Dzēst šo treniņu?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">{{ __('app.delete_training') }}</button>
                    </form>
                @endcan
            @endauth
        </div>
    </div>

    <div class="col-md-6">
        <iframe
            class="w-100 rounded"
            height="320"
            style="border:0"
            loading="lazy"
            allowfullscreen
            referrerpolicy="no-referrer-when-downgrade"
            title="{{ $training->location->name }}"
            src="https://maps.google.com/maps?q={{ urlencode($training->location->address) }}&output=embed">
        </iframe>
    </div>
</div>
@endsection