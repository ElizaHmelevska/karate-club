@extends('layouts.app')
@section('title', __('app.trash'))

@section('content')
<h1>{{ __('app.trash') }}</h1>

<a href="{{ route('admin.users.index') }}">← {{ __('app.back') }}</a>

{{-- Deleted users --}}
<h2>{{ __('app.deleted_users') }}</h2>

@forelse($deletedUsers as $user)
    <div>
        <span>{{ $user->name }} {{ $user->surname }} — {{ $user->email }}</span>
        <span>Dzēsts: {{ $user->deleted_at->format('d.m.Y') }}</span>

        <form method="POST" action="{{ route('admin.users.restore', $user->id) }}" style="display:inline">
            @csrf
            <button type="submit">{{ __('app.restore_user') }}</button>
        </form>
    </div>
@empty
    <p>{{ __('app.no_deleted_users') }}</p>
@endforelse

{{-- Deleted trainings --}}
<h2>{{ __('app.deleted_trainings') }}</h2>

@forelse($deletedTrainings as $training)
    <div>
        <span>
            {{ $training->starts_at->format('d.m.Y H:i') }}
            — {{ $training->coach->name }} {{ $training->coach->surname }}
            — {{ $training->location->name }}
        </span>
        <span>Dzēsts: {{ $training->deleted_at->format('d.m.Y') }}</span>

        <form method="POST" action="{{ route('admin.trainings.restore', $training->id) }}" style="display:inline">
            @csrf
            <button type="submit">{{ __('app.restore_training') }}</button>
        </form>
    </div>
@empty
    <p>{{ __('app.no_deleted_trainings') }}</p>
@endforelse

@endsection