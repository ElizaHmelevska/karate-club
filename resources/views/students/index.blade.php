@extends('layouts.app')
@section('title', __('app.student_list'))

@section('content')
<h1>{{ __('app.student_list') }}</h1>

@forelse($students as $student)
    <div class="training-card">
        <span>{{ $student->name }} {{ $student->surname }}</span>
        <span>{{ $student->email }}</span>
        <span>{{ __('app.rank') }}:
            @if($student->rank)
                <span class="{{ $student->rank->badgeClass() }}">{{ $student->rank->name }}</span>
            @else
                —
            @endif
        </span>

        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf @method('PUT')

            <select name="rank_id" required>
                @foreach($ranks as $rank)
                    <option value="{{ $rank->id }}" @selected($student->rank_id == $rank->id)>
                        {{ $rank->name }}
                    </option>
                @endforeach
            </select>

            <input type="date" name="exam_date" value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" required>

            <button type="submit">{{ __('app.update_rank') }}</button>
        </form>
    </div>
@empty
    <p>Nav studentu.</p>
@endforelse
@endsection