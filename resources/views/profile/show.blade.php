@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')
@section('title', __('app.my_profile'))

@section('content')
<h1>{{ __('app.my_profile') }}</h1>

<div>
    {{-- Profile photo --}}
    @if($user->photo_path)
        <img src="{{ Storage::url($user->photo_path) }}"
             alt="Profila foto"
             style="width:120px;height:120px;object-fit:cover;border-radius:50%">
    @else
        <div style="width:120px;height:120px;border-radius:50%;background:#ccc;display:flex;align-items:center;justify-content:center;font-size:40px">
            👤
        </div>
    @endif

    <p><strong>{{ __('app.name') }}:</strong> {{ $user->name }} {{ $user->surname }}</p>
    <p><strong>{{ __('app.email') }}:</strong> {{ $user->email }}</p>
    <p><strong>{{ __('app.role') }}:</strong> {{ $user->role }}</p>
    <p><strong>{{ __('app.rank') }}:</strong> {{ $user->rank?->name ?? '—' }}</p>
    <p><strong>{{ __('app.gender') }}:</strong> {{ $user->gender ?? '—' }}</p>
    <p><strong>{{ __('app.birth_year') }}:</strong> {{ $user->birth_year ?? '—' }}</p>

    <a href="{{ route('profile.edit') }}">{{ __('app.edit_profile') }}</a>
</div>

{{-- Personal training schedule for students --}}
@if($user->isStudent())
    <h2>{{ __('app.training_list') }}</h2>

    @forelse($user->trainingsAsStudent()->with(['coach', 'location'])->orderBy('starts_at')->get() as $training)
        <div>
            <a href="{{ route('trainings.show', $training) }}">
                {{ $training->starts_at->format('d.m.Y H:i') }} – {{ $training->ends_at->format('H:i') }}
            </a>
            <span>{{ $training->coach->name }} {{ $training->coach->surname }}</span>
            <span>{{ $training->location->name }}</span>
        </div>
    @empty
        <p>{{ __('app.no_trainings') }}</p>
    @endforelse
@endif

{{-- Coach's own trainings --}}
@if($user->isCoach())
    <h2>{{ __('app.training_list') }}</h2>

    @forelse($user->trainingsAsCoach()->with('location')->orderBy('starts_at')->get() as $training)
        <div>
            <a href="{{ route('trainings.show', $training) }}">
                {{ $training->starts_at->format('d.m.Y H:i') }} – {{ $training->ends_at->format('H:i') }}
            </a>
            <span>{{ $training->location->name }}</span>
            <span>{{ $training->registrations()->count() }} {{ __('app.registered_students') }}</span>
        </div>
    @empty
        <p>{{ __('app.no_trainings') }}</p>
    @endforelse
@endif

@endsection