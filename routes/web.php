<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

use App\Http\Controllers\ChatController;

Route::get('/', function () {
    return redirect('/chat');
});

Route::get('/chat', [ChatController::class, 'index']);
Route::post('/chat', [ChatController::class, 'sendMessage']);

Route::get('/demo-form', function () {
    return view('demo-form');
});



