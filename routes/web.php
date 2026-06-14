<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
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
Route::get('/trainings/filter', [TrainingController::class, 'filter'])->name('trainings.filter');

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

Route::middleware('auth')->group(function () {
    Route::get('/profile',        [UserController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit',   [UserController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',        [UserController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/users',                  [AdminController::class, 'index'])->name('admin.users.index');
    Route::put('/admin/users/{user}/role',      [AdminController::class, 'updateRole'])->name('admin.users.role');
    Route::delete('/admin/users/{user}',        [AdminController::class, 'destroy'])->name('admin.users.destroy');
    Route::post('/admin/users/{user}/restore',  [AdminController::class, 'restore'])->name('admin.users.restore');
    Route::post('/admin/trainings/{training}/restore', [AdminController::class, 'restoreTraining'])->name('admin.trainings.restore');
    Route::get('/admin/trash',                  [AdminController::class, 'trash'])->name('admin.trash');
});