<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';





use App\Http\Controllers\EventController;

Route::get('/', [EventController::class, 'index'])->name('events.index');


Route::resource('events', EventController::class)->middleware('auth');

Route::resource('events', EventController::class);


Route::get('events/{event}/pdf', [EventController::class, 'generatePDF'])
    ->name('events.pdf')
    ->middleware('auth');

Route::get('events/{event}/participants/excel', [EventController::class, 'exportParticipantsExcel'])
    ->name('events.participants.excel')
    ->middleware('auth');









