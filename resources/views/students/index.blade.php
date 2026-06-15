@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')
@section('title', __('app.student_list'))

@section('content')
<h1 class="mb-4">{{ __('app.student_list') }}</h1>

<div class="row g-4">
    @foreach($students as $student)
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2 gap-2">
                        @if($student->photo_path)
                            <img src="{{ Storage::url($student->photo_path) }}" alt="{{ $student->name }}"
                                 class="rounded-circle" style="width:48px;height:48px;object-fit:cover">
                        @else
                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white"
                                 style="width:48px;height:48px;font-weight:600">
                                {{ substr($student->name, 0, 1) }}{{ substr($student->surname, 0, 1) }}
                            </div>
                        @endif
                        <h5 class="card-title mb-0">{{ $student->name }} {{ $student->surname }}</h5>
                    </div>

                    <p class="card-text mb-1"><strong>{{ __('app.email') }}:</strong> {{ $student->email }}</p>
                    <p class="card-text mb-1"><strong>{{ __('app.role') }}:</strong> {{ $student->role }}</p>
                    <p class="card-text mb-3"><strong>{{ __('app.rank') }}:</strong>
                        @if($student->rank)
                            <p class="card-text mb-3"><strong>{{ __('app.rank') }}:</strong> {{ $student->rank->name ?? '—' }}</p>
                        @else
                            —
                        @endif
                    </p>

                    <form method="POST" action="{{ route('students.update', $student) }}" class="row g-2">
                        @csrf @method('PUT')

                        <div class="col-12">
                            <select name="rank_id" class="form-select form-select-sm" required>
                                @foreach($ranks as $rank)
                                    <option value="{{ $rank->id }}" @selected($student->rank_id == $rank->id)>
                                        {{ $rank->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <input type="date" name="exam_date" class="form-control form-control-sm"
                                   value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-sm btn-primary w-100">{{ __('app.update_rank') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection