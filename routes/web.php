<?php

use Illuminate\Support\Facades\Route;


Route::middleware('checkAuth')->group(function () {
    Route::get('/', function () {
        return view('welcome');
    });

    Route::get('/conversations', [\App\Http\Controllers\ConversationsController::class, 'index'])->name('conversations.index');
});


Route::get('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('auth.login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'auth'])->name('auth.login.submit');
