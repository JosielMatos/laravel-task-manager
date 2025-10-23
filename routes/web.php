<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('tasks.index'));

Route::middleware(['auth'])->group(function () {
    Route::resource('tasks', TaskController::class);
});

Route::get('/profile', function () {
    return 'Página de perfil em construção';
})->name('profile.edit');

require __DIR__.'/auth.php';
