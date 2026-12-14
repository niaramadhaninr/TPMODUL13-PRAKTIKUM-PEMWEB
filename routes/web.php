<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\TaskController;

// ===== Autentikasi (BONUS) =====
Route::get('/login', function () {
    if (Auth::check()) {
        return redirect()->route('tasks.index');
    }
    return view('login');
})->name('login'); // wajib bernama 'login' karena middleware auth redirect ke sini

Route::post('/auth', [SiteController::class, 'auth'])->name('auth');

Route::get('/logout', function () {
    Auth::logout();
    return redirect('/login');
});

// ===== CRUD Task (hanya untuk user yang sudah login) =====
Route::middleware('auth')->group(function () {
    Route::get('/', [TaskController::class, 'index'])->name('tasks.index');          // GET /
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');     // POST /tasks
    Route::get('/tasks/{id}/edit', [TaskController::class, 'edit'])->name('tasks.edit');       // GET /tasks/{id}/edit
    Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');        // PUT /tasks/{id}
    Route::delete('/tasks/{id}', [TaskController::class, 'delete'])->name('tasks.destroy');    // DELETE /tasks/{id}
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    });