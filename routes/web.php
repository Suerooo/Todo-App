<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});


Route::get('/tasks', function () {
    return 'List of all tasks';
});

Route::get('/tasks/{id}', function ($id) {
    return 'Task number: ' . $id;
});

Route::post('/tasks', function () {
    return 'Create a new task';
});

Route::put('/tasks/{id}', function ($id) {
    return 'Update tasks: ' . $id;
});

Route::patch('/tasks/{id}', function ($id) {
    return 'Partially update tasks: ' . $id;
});

Route::delete('/tasks/{id}', function ($id) {
    return 'Delete tasks: ' . $id;
});

require __DIR__ . '/settings.php';
