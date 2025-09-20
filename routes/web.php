<?php

use App\Models\Student;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentDashboardController;
use Livewire\Volt\Volt;


Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
Route::get('/student', [StudentDashboardController::class, 'index']);
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
Route::get('/students/{id}/edit', [StudentDashboardController::class, 'edit'])->name('students.edit');
Route::post('/students', [StudentDashboardController::class, 'store'])->name('students.store');
Route::put('/students/{id}', [StudentDashboardController::class, 'update'])->name('students.update');
Route::delete('/students/{id}', [StudentDashboardController::class, 'destroy'])->name('students.destroy');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Route::resource('students', StudentDashboardController::class);

    

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');
});

require __DIR__.'/auth.php';
