<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return 'Hello, Nurasyl of Rivia';
});

Route::get('/me', function () {
    return 'Это мой первый бэкенд на PHP!';
});

Route::get('/test', function () {
    return 'Test ';
});

Route::get('/mytask', [TaskController::class, 'index']);

Route::get('/about', function () {
    return view('about');
});

