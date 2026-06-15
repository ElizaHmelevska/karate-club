@extends('layouts.app')
@section('title', __('app.trash'))

@section('content')
<a href="{{ route('admin.users.index') }}" class="btn btn-link mb-3 ps-0">← {{ __('app.back') }}</a>

<h1 class="mb-4">{{ __('app.trash') }}</h1>

<h2 class="mb-3">{{ __('app.deleted_users') }}</h2>
<table class="table mb-4">
    <tbody>
        @forelse($deletedUsers as $user)
            <tr>
                <td>{{ $user->name }} {{ $user->surname }} — {{ $user->email }}</td>
                <td>{{ $user->deleted_at->format('d.m.Y') }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.users.restore', $user->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-success">{{ __('app.restore_user') }}</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td>{{ __('app.no_deleted_users') }}</td></tr>
        @endforelse
    </tbody>
</table>

<h2 class="mb-3">{{ __('app.deleted_trainings') }}</h2>
<table class="table">
    <tbody>
        @forelse($deletedTrainings as $training)
            <tr>
                <td>
                    {{ $training->starts_at->format('d.m.Y H:i') }}
                    — {{ $training->coach->name }} {{ $training->coach->surname }}
                    — {{ $training->location->name }}
                </td>
                <td>{{ $training->deleted_at->format('d.m.Y') }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.trainings.restore', $training->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-success">{{ __('app.restore_training') }}</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td>{{ __('app.no_deleted_trainings') }}</td></tr>
        @endforelse
    </tbody>
</table>
@endsection