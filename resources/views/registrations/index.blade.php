@extends('layouts.app')
@section('title', __('app.registered_students'))

@section('content')
<a href="{{ route('trainings.show', $training) }}">← {{ __('app.back') }}</a>

<h1>{{ __('app.registered_students') }}</h1>
<h2>{{ $training->starts_at->format('d.m.Y H:i') }}</h2>

@forelse($training->students as $student)
    <div>
        <span>{{ $student->name }} {{ $student->surname }}</span>
        <span>{{ $student->email }}</span>
        <span>{{ $student->rank?->name ?? '—' }}</span>
    </div>
@empty
    <p>Nav reģistrēto studentu.</p>
@endforelse
@endsection