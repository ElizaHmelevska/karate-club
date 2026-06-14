@extends('layouts.app')
@section('title', __('app.training_list'))

@section('content')
<h1>{{ __('app.training_list') }}</h1>

{{-- Filter form — no submit button needed, filters on change --}}
<div id="filters">
    <select id="filter-location">
        <option value="">{{ __('app.all_locations') }}</option>
        @foreach($locations as $loc)
            <option value="{{ $loc->id }}">{{ $loc->name }}</option>
        @endforeach
    </select>

    <select id="filter-coach">
        <option value="">{{ __('app.all_coaches') }}</option>
        @foreach($coaches as $coach)
            <option value="{{ $coach->id }}">{{ $coach->name }} {{ $coach->surname }}</option>
        @endforeach
    </select>

    <input type="date" id="filter-date">

    <button id="clear-filters">{{ __('app.clear_filters') }}</button>
</div>

{{-- This div is updated by JavaScript --}}
<div id="trainings-list">
    @forelse($trainings as $training)
        <div class="training-card">
            <h2>
                <a href="{{ route('trainings.show', $training) }}">
                    {{ $training->starts_at->format('d.m.Y') }}
                    {{ $training->starts_at->format('H:i') }}–{{ $training->ends_at->format('H:i') }}
                </a>
            </h2>
            <p>{{ __('app.coach') }}: {{ $training->coach->name }} {{ $training->coach->surname }}</p>
            <p>{{ __('app.location') }}: {{ $training->location->name }}</p>
            <p>
                @if($training->max_students)
                    {{ $training->registrations->count() }}/{{ $training->max_students }}
                    @if(!$training->hasSpace())
                        <strong>{{ __('app.full') }}</strong>
                    @endif
                @endif
            </p>
        </div>
    @empty
        <p>{{ __('app.no_trainings') }}</p>
    @endforelse
</div>

<script>
const filterUrl   = "{{ route('trainings.filter') }}";
const showUrl     = "{{ url('/trainings') }}/";
const noTrainings = "{{ __('app.no_trainings') }}";
const labelCoach    = "{{ __('app.coach') }}";
const labelLocation = "{{ __('app.location') }}";
const labelFull     = "{{ __('app.full') }}";

const locationSelect = document.getElementById('filter-location');
const coachSelect    = document.getElementById('filter-coach');
const dateInput      = document.getElementById('filter-date');
const list           = document.getElementById('trainings-list');
const clearBtn       = document.getElementById('clear-filters');

function buildCard(t) {
    const spotsText = t.max_students
        ? `${t.spots}/${t.max_students}${!t.has_space ? ' <strong>' + labelFull + '</strong>' : ''}`
        : '';

    return `
        <div class="training-card">
            <h2><a href="${showUrl}${t.id}">
                ${t.starts_at}–${t.ends_at}
            </a></h2>
            <p>${labelCoach}: ${t.coach}</p>
            <p>${labelLocation}: ${t.location}</p>
            ${spotsText ? `<p>${spotsText}</p>` : ''}
        </div>`;
}

async function fetchTrainings() {
    const params = new URLSearchParams();
    if (locationSelect.value) params.set('location_id', locationSelect.value);
    if (coachSelect.value)    params.set('coach_id', coachSelect.value);
    if (dateInput.value)      params.set('date', dateInput.value);

    list.innerHTML = '<p>Ielādē...</p>';

    try {
        const res  = await fetch(`${filterUrl}?${params.toString()}`);
        const data = await res.json();

        if (data.length === 0) {
            list.innerHTML = `<p>${noTrainings}</p>`;
        } else {
            list.innerHTML = data.map(buildCard).join('');
        }
    } catch (e) {
        list.innerHTML = '<p>Kļūda ielādējot treniņus.</p>';
    }
}

// Trigger fetch on any filter change
locationSelect.addEventListener('change', fetchTrainings);
coachSelect.addEventListener('change', fetchTrainings);
dateInput.addEventListener('change', fetchTrainings);

// Clear all filters
clearBtn.addEventListener('click', () => {
    locationSelect.value = '';
    coachSelect.value    = '';
    dateInput.value      = '';
    fetchTrainings();
});
</script>
@endsection