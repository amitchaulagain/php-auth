<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MailController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/auth-test', function () {
    return view('auth-test');
});

Route::get('/send-mail', [MailController::class, 'showForm'])->name('send.mail');
Route::post('/send-mail', [MailController::class, 'sendEmail'])->name('send.email');
