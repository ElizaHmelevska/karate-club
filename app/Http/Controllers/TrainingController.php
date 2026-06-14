<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Training;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrainingController extends Controller
{
    public function index(Request $request)
    {
        $query = Training::with(['coach', 'location', 'registrations'])
                         ->orderBy('starts_at');

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        if ($request->filled('coach_id')) {
            $query->where('coach_id', $request->coach_id);
        }
        if ($request->filled('date')) {
            $query->whereDate('starts_at', $request->date);
        }

        $trainings = $query->get();
        $locations = Location::all();
        $coaches   = User::where('role', 'coach')->get();

        return view('trainings.index', compact('trainings', 'locations', 'coaches'));
    }

    public function show(Training $training)
    {
        $training->load(['coach.rank', 'location', 'students.rank']);

        $isRegistered = Auth::check()
            ? $training->students->contains('id', Auth::id())
            : false;

        return view('trainings.show', compact('training', 'isRegistered'));
    }

    public function create()
    {
        if (request()->user()->cannot('create', Training::class)) {
            abort(403);
        }
        $locations = Location::all();
        return view('trainings.create', compact('locations'));
    }

    public function store(Request $request)
    {
        if (request()->user()->cannot('create', Training::class)) {
            abort(403);
        }
        $data = $request->validate([
            'location_id'  => ['required', 'exists:locations,id'],
            'starts_at'    => ['required', 'date', 'after:now'],
            'ends_at'      => ['required', 'date', 'after:starts_at'],
            'max_students' => ['nullable', 'integer', 'min:1'],
        ]);

        $data['coach_id'] = Auth::id();
        Training::create($data);

        return redirect()->route('trainings.index')
                         ->with('success', __('app.training_created'));
    }

    public function edit(Training $training)
    {
        if (request()->user()->cannot('update', $training)) {
            abort(403);
        }
        $locations = Location::all();
        return view('trainings.edit', compact('training', 'locations'));
    }

    public function update(Request $request, Training $training)
    {
        if (request()->user()->cannot('update', $training)) {
            abort(403);
        }
        $data = $request->validate([
            'location_id'  => ['required', 'exists:locations,id'],
            'starts_at'    => ['required', 'date'],
            'ends_at'      => ['required', 'date', 'after:starts_at'],
            'max_students' => ['nullable', 'integer', 'min:1'],
        ]);

        $training->update($data);

        return redirect()->route('trainings.show', $training)
                         ->with('success', __('app.training_updated'));
    }

    public function destroy(Training $training)
    {
        if (request()->user()->cannot('delete', $training)) {
            abort(403);
        }
        $training->delete();

        return redirect()->route('trainings.index')
                         ->with('success', __('app.training_deleted'));
    }

    /** Returns filtered trainings as JSON for AJAX requests */
    public function filter(Request $request)
    {
        $query = Training::with(['coach', 'location', 'registrations'])
                        ->orderBy('starts_at');

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        if ($request->filled('coach_id')) {
            $query->where('coach_id', $request->coach_id);
        }
        if ($request->filled('date')) {
            $query->whereDate('starts_at', $request->date);
        }

        $trainings = $query->get()->map(function ($training) {
            return [
                'id'           => $training->id,
                'starts_at'    => $training->starts_at->format('d.m.Y H:i'),
                'ends_at'      => $training->ends_at->format('H:i'),
                'coach'        => $training->coach->name . ' ' . $training->coach->surname,
                'location'     => $training->location->name,
                'address'      => $training->location->address,
                'spots'        => $training->registrations->count(),
                'max_students' => $training->max_students,
                'has_space'    => $training->hasSpace(),
                'url'          => route('trainings.show', $training->id),
            ];
        });

        return response()->json($trainings);
    }
}