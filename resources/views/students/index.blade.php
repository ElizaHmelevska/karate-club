@extends('layouts.app')
@section('title', __('app.student_list'))

@section('content')
<h1>{{ __('app.student_list') }}</h1>

@forelse($students as $student)
    <div>
        <span>{{ $student->name }} {{ $student->surname }}</span>
        <span>{{ $student->email }}</span>
        <span>{{ __('app.rank') }}: {{ $student->rank?->name ?? '—' }}</span>

        <form method="POST" action="{{ route('students.update', $student) }}" style="display:inline">
            @csrf @method('PUT')
            <select name="rank_id">
                @foreach($ranks as $rank)
                    <option value="{{ $rank->id }}" @selected($student->rank_id == $rank->id)>
                        {{ $rank->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit">{{ __('app.update_rank') }}</button>
        </form>
    </div>
@empty
    <p>Nav studentu.</p>
@endforelse
@endsection