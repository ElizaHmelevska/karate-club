<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('trainings.index'));

Route::get('/language/{locale}', function (string $locale) {
    if (in_array($locale, ['lv', 'en'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('language.switch');

Route::middleware('guest')->group(function () {
    Route::get('/register',  [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/login',     [LoginController::class, 'create'])->name('login');
    Route::post('/login',    [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
     ->name('logout')->middleware('auth');


Route::get('/trainings', [TrainingController::class, 'index'])->name('trainings.index');

Route::middleware('auth')->group(function () {
    Route::get('/trainings/create',          [TrainingController::class, 'create'])->name('trainings.create');
    Route::post('/trainings',                [TrainingController::class, 'store'])->name('trainings.store');
    Route::get('/trainings/{training}/edit', [TrainingController::class, 'edit'])->name('trainings.edit');
    Route::put('/trainings/{training}',      [TrainingController::class, 'update'])->name('trainings.update');
    Route::delete('/trainings/{training}',   [TrainingController::class, 'destroy'])->name('trainings.destroy');
});

Route::get('/trainings/{training}', [TrainingController::class, 'show'])->name('trainings.show');

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::post('/trainings/{training}/register',   [RegistrationController::class, 'store'])->name('registrations.store');
    Route::delete('/trainings/{training}/register', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
});

Route::get('/trainings/{training}/students', [RegistrationController::class, 'index'])
     ->name('registrations.index')
     ->middleware(['auth', 'role:coach,admin']);

Route::middleware(['auth', 'role:coach,admin'])->group(function () {
    Route::get('/students',        [StudentController::class, 'index'])->name('students.index');
    Route::put('/students/{user}', [StudentController::class, 'update'])->name('students.update');
});

Route::get('/profile', fn() => 'Profils — atnāks 3. dienā')
     ->name('profile.show')->middleware('auth');

Route::get('/admin/users', fn() => 'Lietotāji — atnāks 3. dienā')
     ->name('admin.users.index')->middleware(['auth', 'role:admin']);