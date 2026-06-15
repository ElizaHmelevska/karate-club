@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')
@section('title', __('app.my_profile'))

@section('content')
<h1>{{ __('app.my_profile') }}</h1>

<div class="training-detail">
    <div class="profile-header">
        @if($user->photo_path)
            <img src="{{ Storage::url($user->photo_path) }}"
                 alt="Profila foto"
                 style="width:100px;height:100px;object-fit:cover;border-radius:50%">
        @else
            <div style="width:100px;height:100px;border-radius:50%;background:#e5e7eb;
                        display:flex;align-items:center;justify-content:center;font-size:36px">
                👤
            </div>
        @endif

        <div class="profile-info">
            <h2>{{ $user->name }} {{ $user->surname }}</h2>
            <p><strong>{{ __('app.email') }}:</strong> {{ $user->email }}</p>
            <p><strong>{{ __('app.role') }}:</strong> {{ $user->role }}</p>
            <p><strong>{{ __('app.rank') }}:</strong>
                @if($user->rank)
                    <span class="{{ $user->rank->badgeClass() }}">{{ $user->rank->name }}</span>
                @else
                    —
                @endif
            </p>
            <p><strong>{{ __('app.gender') }}:</strong> {{ $user->gender ?? '—' }}</p>
            <p><strong>{{ __('app.birth_year') }}:</strong> {{ $user->birth_year ?? '—' }}</p>
        </div>
    </div>

    <div class="training-actions">
        <a href="{{ route('profile.edit') }}" class="btn">{{ __('app.edit_profile') }}</a>
    </div>
</div>

{{-- Belt history --}}
@if($user->rankHistory->isNotEmpty())
    <h2>{{ __('app.belt_history') }}</h2>

    <table>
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
                    <td>
                        @if($entry->rank)
                            <span class="{{ $entry->rank->badgeClass() }}">{{ $entry->rank->name }}</span>
                        @else
                            —
                        @endif
                    </td>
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

{{-- Personal training schedule --}}
@if($user->isStudent())
    <h2>{{ __('app.training_list') }}</h2>
    @forelse($user->trainingsAsStudent()->with(['coach', 'location'])->orderBy('starts_at')->get() as $training)
        <div class="training-card">
            <h3>
                <a href="{{ route('trainings.show', $training) }}">
                    {{ $training->starts_at->format('d.m.Y H:i') }} – {{ $training->ends_at->format('H:i') }}
                </a>
            </h3>
            <p>{{ __('app.coach') }}: {{ $training->coach->name }} {{ $training->coach->surname }}</p>
            <p>{{ __('app.location') }}: {{ $training->location->name }}</p>
        </div>
    @empty
        <p>{{ __('app.no_trainings') }}</p>
    @endforelse
@endif

@if($user->isCoach())
    <h2>{{ __('app.training_list') }}</h2>
    @forelse($user->trainingsAsCoach()->with('location')->orderBy('starts_at')->get() as $training)
        <div class="training-card">
            <h3>
                <a href="{{ route('trainings.show', $training) }}">
                    {{ $training->starts_at->format('d.m.Y H:i') }} – {{ $training->ends_at->format('H:i') }}
                </a>
            </h3>
            <p>{{ __('app.location') }}: {{ $training->location->name }}</p>
            <p>{{ $training->registrations()->count() }} {{ __('app.registered_students') }}</p>
        </div>
    @empty
        <p>{{ __('app.no_trainings') }}</p>
    @endforelse
@endif

@endsection