<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/conversations', [\App\Http\Controllers\ConversationsController::class, 'index'], function (){
    return view('conversations.index');
})->name('conversations.index');
