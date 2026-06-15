@extends('layouts.app')
@section('title', __('app.registered_students'))

@section('content')
<a href="{{ route('trainings.show', $training) }}" class="btn btn-link mb-3 ps-0">← {{ __('app.back') }}</a>

<h1>{{ __('app.registered_students') }}</h1>
<h5 class="text-secondary mb-3">{{ $training->starts_at->format('d.m.Y H:i') }}</h5>

<table class="table">
    <thead>
        <tr>
            <th>{{ __('app.name') }}</th>
            <th>{{ __('app.email') }}</th>
            <th>{{ __('app.rank') }}</th>
        </tr>
    </thead>
    <tbody>
        @forelse($training->students as $student)
            <tr>
                <td>{{ $student->name }} {{ $student->surname }}</td>
                <td>{{ $student->email }}</td>
                <td>
                    @if($student->rank)
                        <td>{{ $student->rank->name ?? '—' }}</td>
                    @else
                        —
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="3">Nav reģistrēto studentu.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection