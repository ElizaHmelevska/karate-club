<?php

namespace App\Http\Controllers;

use App\Models\Rank;
use App\Models\RankHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            'rank_id'   => ['required', 'exists:ranks,id'],
            'exam_date' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $user->update(['rank_id' => $request->rank_id]);

        RankHistory::create([
            'user_id'    => $user->id,
            'rank_id'    => $request->rank_id,
            'awarded_by' => Auth::id(),
            'exam_date'  => $request->exam_date,
        ]);

        return back()->with('success', $user->name . ' ' . __('app.rank_updated'));
    }
}