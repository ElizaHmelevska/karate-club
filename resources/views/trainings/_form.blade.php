<label>{{ __('app.location') }}
    <select name="location_id" required>
        <option value="">— izvēlieties —</option>
        @foreach($locations as $loc)
            <option value="{{ $loc->id }}"
                @selected(old('location_id', $training->location_id ?? '') == $loc->id)>
                {{ $loc->name }} — {{ $loc->address }}
            </option>
        @endforeach
    </select>
</label>
@error('location_id')<span>{{ $message }}</span>@enderror

<label>{{ __('app.start_time') }}
    <input type="datetime-local" name="starts_at"
           value="{{ old('starts_at', isset($training) ? $training->starts_at->format('Y-m-d\TH:i') : '') }}"
           required>
</label>
@error('starts_at')<span>{{ $message }}</span>@enderror

<label>{{ __('app.end_time') }}
    <input type="datetime-local" name="ends_at"
           value="{{ old('ends_at', isset($training) ? $training->ends_at->format('Y-m-d\TH:i') : '') }}"
           required>
</label>
@error('ends_at')<span>{{ $message }}</span>@enderror

<label>{{ __('app.max_students') }}
    <input type="number" name="max_students" min="1"
           value="{{ old('max_students', $training->max_students ?? '') }}">
    <small>Atstājiet tukšu, ja nav ierobežojuma</small>
</label>
@error('max_students')<span>{{ $message }}</span>@enderror