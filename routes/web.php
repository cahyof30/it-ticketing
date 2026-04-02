<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dash', function () {
    return view('components.dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Volt::route('/tickets', 'ticket.index')->middleware('auth');
Volt::route('/tickets/create', 'ticket.create')->middleware('auth');
Volt::route('/tickets/{id}', 'ticket.show')->middleware('auth');
require __DIR__.'/auth.php';
