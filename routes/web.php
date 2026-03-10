<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
Route::get('/', function () {
    return 'Hello, Nurasyl of Rivia';
})->name("home");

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
Route::get('/test-login', function () {
    $user = User::where('email', 'geralt@rivia.com')->first();
    Auth::login($user);

    return 'Вы успешно вошли в систему! Теперь попробуйте перейти на /dashboard';
});

Route::middleware(['auth', 'check.status'])->group(function () {
    Route::get('/dashboard', function () {
        return 'Welcome Dashboard';
    })->name('dashboard');
    Route::get('/settings', function () {
        return 'Settings';
    })->name('settings');
});
