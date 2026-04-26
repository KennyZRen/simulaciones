<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

// 1. Ruta para la pantalla de configuración (Setup)
Route::get('/setup', function () {
    return view('setup'); // Necesitas crear un archivo setup.blade.php similar a simulador.blade.php
});

// 2. Ruta para el motor del examen, ahora esperando variables
Route::get('/simulador/{categoryId}/{limit}', function ($categoryId, $limit) {
    return view('simulador', [
        'categoryId' => $categoryId,
        'limit' => $limit
    ]);
});