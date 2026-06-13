<?php

namespace App\Http\Controllers;

use App\Models\Training;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::with('rank')->orderBy('surname')->get();
        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => ['required', 'in:student,coach,admin'],
        ]);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Nevar mainīt pašam savu lomu.');
        }

        $user->update(['role' => $request->role]);

        return back()->with('success', __('app.role_updated'));
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Nevar dzēst pats sevi.');
        }

        $user->delete();

        return back()->with('success', __('app.user_deleted'));
    }

    public function trash()
    {
        $deletedUsers    = User::onlyTrashed()->get();
        $deletedTrainings = Training::onlyTrashed()->with(['coach', 'location'])->get();

        return view('admin.trash', compact('deletedUsers', 'deletedTrainings'));
    }

    public function restore(int $id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return back()->with('success', __('app.user_restored'));
    }

    public function restoreTraining(int $id)
    {
        $training = Training::onlyTrashed()->findOrFail($id);
        $training->restore();

        return back()->with('success', __('app.training_restored'));
    }
}