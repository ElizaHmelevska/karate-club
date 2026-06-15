@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')
@section('title', __('app.my_profile'))

@section('content')
<h1 class="mb-4">{{ __('app.my_profile') }}</h1>

<div class="row mb-4 align-items-center">
    <div class="col-auto">
        @if($user->photo_path)
            <img src="{{ Storage::url($user->photo_path) }}" alt="{{ $user->name }}"
                 class="rounded-circle" style="width:100px;height:100px;object-fit:cover">
        @else
            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white"
                 style="width:100px;height:100px;font-size:2rem">
                {{ substr($user->name, 0, 1) }}{{ substr($user->surname, 0, 1) }}
            </div>
        @endif
    </div>

    <div class="col">
        <h3>{{ $user->name }} {{ $user->surname }}</h3>
        <p class="mb-1"><strong>{{ __('app.email') }}:</strong> {{ $user->email }}</p>
        <p class="mb-1"><strong>{{ __('app.role') }}:</strong> {{ $user->role }}</p>
            @if($user->rank)
            <p class="mb-1"><strong>{{ __('app.rank') }}:</strong> {{ $user->rank->name ?? '—' }}</p>
            @else
                —
            @endif
        </p>
        <p class="mb-1"><strong>{{ __('app.gender') }}:</strong> {{ $user->gender ?? '—' }}</p>
        <p class="mb-1"><strong>{{ __('app.birth_year') }}:</strong> {{ $user->birth_year ?? '—' }}</p>
    </div>

    <div class="col-auto">
        <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">{{ __('app.edit_profile') }}</a>
    </div>
</div>

{{-- Belt history --}}
@if($user->rankHistory->isNotEmpty())
    <h2 class="mb-3">{{ __('app.belt_history') }}</h2>
    <table class="table table-sm mb-4">
        <thead>
            <tr>
                <th>{{ __('app.date') }}</th>
                <th>{{ __('app.rank') }}</th>
                <th>{{ __('app.awarded_by') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($user->rankHistory as $entry)
                <tr>
                    <td>{{ $entry->exam_date->format('d.m.Y') }}</td>
                        @if($entry->rank)
                            <td>{{ $entry->rank->name ?? '—' }}</td>
                        @else
                            —
                        @endif
                    <td>
                        @if($entry->awardedBy)
                            {{ $entry->awardedBy->name }} {{ $entry->awardedBy->surname }}
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

{{-- Student training schedule --}}
@if($user->isStudent())
    <h2 class="mb-3">{{ __('app.training_list') }}</h2>
    <ul class="list-group mb-4">
        @forelse($user->trainingsAsStudent()->with(['coach', 'location'])->orderBy('starts_at')->get() as $training)
            <li class="list-group-item">
                <a href="{{ route('trainings.show', $training) }}">
                    {{ $training->starts_at->format('d.m.Y H:i') }} – {{ $training->ends_at->format('H:i') }}
                </a>
                — {{ __('app.location') }}: {{ $training->location->name }}
            </li>
        @empty
            <li class="list-group-item">{{ __('app.no_trainings') }}</li>
        @endforelse
    </ul>
@endif

{{-- Coach trainings --}}
@if($user->isCoach())
    <h2 class="mb-3">{{ __('app.training_list') }}</h2>
    <ul class="list-group mb-4">
        @forelse($user->trainingsAsCoach()->with('location')->orderBy('starts_at')->get() as $training)
            <li class="list-group-item">
                <a href="{{ route('trainings.show', $training) }}">
                    {{ $training->starts_at->format('d.m.Y H:i') }} – {{ $training->ends_at->format('H:i') }}
                </a>
                — {{ __('app.location') }}: {{ $training->location->name }}
                — {{ $training->registrations()->count() }} {{ __('app.registered_students') }}
            </li>
        @empty
            <li class="list-group-item">{{ __('app.no_trainings') }}</li>
        @endforelse
    </ul>
@endif
@endsection