<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ReceivedController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('auth.login');
})->name('login');
Route::group(['middleware' => ['auth']], function () {
    // Show the form (index page)
    Route::get('received', [ReceivedController::class, 'index'])->name('received.index');

    // Handle form submission to update payment
    Route::post('received', [ReceivedController::class, 'update'])->name('received.update');

    Route::get('/guests/export', [GuestController::class, 'export'])->name('guests.export');
    Route::post('/guests/import', [GuestController::class, 'import'])->name('guests.import');
    Route::resource('guests', GuestController::class)->except(['show']);
    Route::get('guests/logout', [GuestController::class, 'logout'])->name('guests.logout');
});
Auth::routes();
