<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                  => ['required', 'string', 'max:100'],
            'surname'               => ['required', 'string', 'max:100'],
            'email'                 => ['required', 'email', 'unique:users,email'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
            'gender'                => ['nullable', 'string'],
            'birth_year'            => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
        ]);

        $user = User::create([
            'name'       => $data['name'],
            'surname'    => $data['surname'],
            'email'      => $data['email'],
            'password'   => Hash::make($data['password']),  
            'role'       => 'student',                     
            'gender'     => $data['gender'] ?? null,
            'birth_year' => $data['birth_year'] ?? null,
        ]);

        Auth::login($user);

        return redirect()->route('trainings.index')
                         ->with('success', 'Reģistrācija veiksmīga! Laipni lūdzam!');
    }
}