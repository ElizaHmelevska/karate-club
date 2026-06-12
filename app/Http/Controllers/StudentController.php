<?php

namespace App\Http\Controllers;

use App\Models\Rank;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = User::where('role', 'student')->with('rank')->orderBy('surname')->get();
        $ranks    = Rank::all();
        return view('students.index', compact('students', 'ranks'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'rank_id' => ['required', 'exists:ranks,id'],
        ]);

        $user->update(['rank_id' => $request->rank_id]);

        return back()->with('success', $user->name . ' ' . __('app.rank_updated'));
    }
}