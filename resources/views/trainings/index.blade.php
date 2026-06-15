@extends('layouts.app')
@section('title', __('app.training_list'))

@section('content')
<h1 class="mb-4">{{ __('app.training_list') }}</h1>

<form class="row g-2 mb-3">
    <div class="col-md-3">
        <select class="form-select" id="filter-location">
            <option value="">{{ __('app.all_locations') }}</option>
            @foreach($locations as $loc)
                <option value="{{ $loc->id }}">{{ $loc->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <select class="form-select" id="filter-coach">
            <option value="">{{ __('app.all_coaches') }}</option>
            @foreach($coaches as $coach)
                <option value="{{ $coach->id }}">{{ $coach->name }} {{ $coach->surname }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <input type="date" class="form-control" id="filter-date">
    </div>

    <div class="col-md-3">
        <button type="button" id="clear-filters" class="btn btn-outline-secondary w-100">
            {{ __('app.clear_filters') }}
        </button>
    </div>
</form>

<table class="table table-striped align-middle">
    <thead>
        <tr>
            <th>{{ __('app.date') }}</th>
            <th>{{ __('app.coach') }}</th>
            <th>{{ __('app.location') }}</th>
            <th>{{ __('app.registered_students') }}</th>
            <th></th>
        </tr>
    </thead>
    <tbody id="trainings-table-body">
        @forelse($trainings as $training)
            <tr>
                <td>{{ $training->starts_at->format('d.m.Y H:i') }}–{{ $training->ends_at->format('H:i') }}</td>
                <td>{{ $training->coach->name }} {{ $training->coach->surname }}</td>
                <td>{{ $training->location->name }}</td>
                <td>
                    @if($training->max_students)
                        {{ $training->registrations->count() }}/{{ $training->max_students }}
                        @if(!$training->hasSpace())
                            <span class="badge bg-danger">{{ __('app.full') }}</span>
                        @endif
                    @else
                        {{ $training->registrations->count() }}
                    @endif
                </td>
                <td>
                    <a href="{{ route('trainings.show', $training) }}" class="btn btn-sm btn-primary">
                        {{ __('app.training_detail') }}
                    </a>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">{{ __('app.no_trainings') }}</td></tr>
        @endforelse
    </tbody>
</table>

<script>
const filterUrl   = "{{ route('trainings.filter') }}";
const showUrl     = "{{ url('/trainings') }}/";
const labelFull   = "{{ __('app.full') }}";
const labelDetail = "{{ __('app.training_detail') }}";
const noTrainings = "{{ __('app.no_trainings') }}";

const locationSelect = document.getElementById('filter-location');
const coachSelect    = document.getElementById('filter-coach');
const dateInput      = document.getElementById('filter-date');
const clearBtn       = document.getElementById('clear-filters');
const tbody          = document.getElementById('trainings-table-body');

function buildRow(t) {
    var spots = String(t.spots);
    if (t.max_students) {
        spots += '/' + t.max_students;
        if (!t.has_space) {
            spots += ' <span class="badge bg-danger">' + labelFull + '</span>';
        }
    }

    return '<tr>' +
        '<td>' + t.starts_at + '\u2013' + t.ends_at + '</td>' +
        '<td>' + t.coach + '</td>' +
        '<td>' + t.location + '</td>' +
        '<td>' + spots + '</td>' +
        '<td><a href="' + showUrl + t.id + '" class="btn btn-sm btn-primary">' + labelDetail + '</a></td>' +
        '</tr>';
}

async function fetchTrainings() {
    var params = new URLSearchParams();
    if (locationSelect.value) params.set('location_id', locationSelect.value);
    if (coachSelect.value)    params.set('coach_id', coachSelect.value);
    if (dateInput.value)      params.set('date', dateInput.value);

    try {
        var res  = await fetch(filterUrl + '?' + params.toString());
        var data = await res.json();

        if (data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5">' + noTrainings + '</td></tr>';
        } else {
            tbody.innerHTML = data.map(buildRow).join('');
        }
    } catch (e) {
        console.error('Filter error:', e);
    }
}

locationSelect.addEventListener('change', fetchTrainings);
coachSelect.addEventListener('change', fetchTrainings);
dateInput.addEventListener('change', fetchTrainings);

clearBtn.addEventListener('click', function () {
    locationSelect.value = '';
    coachSelect.value    = '';
    dateInput.value      = '';
    fetchTrainings();
});
</script>
@endsection