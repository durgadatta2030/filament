<?php

use App\Http\Controllers\MailTestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mail-test', [MailTestController::class, 'index'])->name('mail-test.index');
Route::post('/mail-test', [MailTestController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('mail-test.store');
