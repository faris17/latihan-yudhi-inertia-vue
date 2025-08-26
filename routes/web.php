<?php

use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    $data = User::get();
    return Inertia::render('Dashboard', [
        'data' => $data
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('testApi', function (){
    return response()->json(['data' => 'Faris']);
});

Route::resource('users', UserController::class);

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
