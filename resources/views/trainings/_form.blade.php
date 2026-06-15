<div class="mb-3">
    <label class="form-label">{{ __('app.location') }}</label>
    <select name="location_id" class="form-select" required>
        <option value="">— izvēlieties —</option>
        @foreach($locations as $loc)
            <option value="{{ $loc->id }}"
                @selected(old('location_id', $training->location_id ?? '') == $loc->id)>
                {{ $loc->name }} — {{ $loc->address }}
            </option>
        @endforeach
    </select>
    @error('location_id')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">{{ __('app.start_time') }}</label>
    <input type="datetime-local" name="starts_at" class="form-control"
           value="{{ old('starts_at', isset($training) ? $training->starts_at->format('Y-m-d\TH:i') : '') }}"
           required>
    @error('starts_at')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">{{ __('app.end_time') }}</label>
    <input type="datetime-local" name="ends_at" class="form-control"
           value="{{ old('ends_at', isset($training) ? $training->ends_at->format('Y-m-d\TH:i') : '') }}"
           required>
    @error('ends_at')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">{{ __('app.max_students') }}</label>
    <input type="number" name="max_students" class="form-control" min="1"
           value="{{ old('max_students', $training->max_students ?? '') }}">
    <div class="form-text">Atstājiet tukšu, ja nav ierobežojuma</div>
    @error('max_students')<div class="text-danger small">{{ $message }}</div>@enderror
</div>