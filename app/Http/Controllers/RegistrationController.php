<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
        public function store(Training $training)
    {
        $training->load('students');

        if ($training->students->contains('id', Auth::id())) {
            return back()->with('error', __('app.already_registered'));
        }

        if (!$training->hasSpace()) {
            return back()->with('error', __('app.training_full'));
        }

        Registration::create([
            'student_id'  => Auth::id(),
            'training_id' => $training->id,
        ]);

        return back()->with('success', __('app.registered_success'));
    }

public function destroy(Training $training)
{
    Registration::where('student_id', Auth::id())
                ->where('training_id', $training->id)
                ->delete();

    return back()->with('success', __('app.cancelled_success'));
}


    public function index(Training $training)
    {
        $training->load('students.rank');
        return view('registrations.index', compact('training'));
    }
}