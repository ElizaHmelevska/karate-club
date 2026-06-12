<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return redirect()->route('trainings.index'); });

Route::middleware('guest')->group(function () {
    Route::get('/register',  [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('/login',     [LoginController::class, 'create'])->name('login');
    Route::post('/login',    [LoginController::class, 'store'])->name('login.store');
});


Route::post('/logout', [LoginController::class, 'destroy'])
     ->name('logout')
     ->middleware('auth');


Route::get('/trainings', fn() => 'Treniņi — atnāks 2. dienā')
     ->name('trainings.index');

Route::get('/trainings/create', fn() => 'Izveidot treniņu — atnāks 2. dienā')
     ->name('trainings.create');

Route::get('/profile', fn() => 'Profils — atnāks 3. dienā')
     ->name('profile.show');

Route::get('/admin/users', fn() => 'Lietotāji — atnāks 3. dienā')
     ->name('admin.users.index');