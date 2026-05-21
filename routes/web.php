<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ToDoController;
use App\Http\Controllers\DiaryController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('welcome');
    })->name('welcome');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('/why', function () {
        return view('why');
    });

    Route::get('/todos', [ToDoController::class, 'index'])->name('todos.index');
    Route::get('/todos/create', [ToDoController::class, 'create'])->name('todos.create');
    Route::post('/todos', [ToDoController::class, 'store'])->name('todos.store');
    Route::get('/todos/{todo}', [ToDoController::class, 'show'])->name('todos.show');
    Route::get('/todos/{todo}/edit', [ToDoController::class, 'edit'])->name('todos.edit');
    Route::put('/todos/{todo}', [ToDoController::class, 'update'])->name('todos.update');
    Route::delete('/todos/{todo}', [ToDoController::class, 'destroy'])->name('todos.destroy');

    Route::get('/diaries', [DiaryController::class, 'index'])->name('diaries.index');
    Route::get('/diaries/create', [DiaryController::class, 'create'])->name('diaries.create');
    Route::post('/diaries', [DiaryController::class, 'store'])->name('diaries.store');
    Route::get('/diaries/{diary}', [DiaryController::class, 'show'])->name('diaries.show');
    Route::get('/diaries/{diary}/edit', [DiaryController::class, 'edit'])->name('diaries.edit');
    Route::put('/diaries/{diary}', [DiaryController::class, 'update'])->name('diaries.update');
    Route::delete('/diaries/{diary}', [DiaryController::class, 'destroy'])->name('diaries.destroy');

    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
});
