<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ViewController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodoController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [ViewController::class, 'home'])->name('home')->middleware('auth');
Route::get('/login', [ViewController::class, 'login'])->name('login');
Route::get('/register', [ViewController::class, 'register'])->name('register');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');

Route::put('/todos/{todo}', [TodoController::class, 'update'])->name('todos.update');
Route::get('/todos/{todo}/edit', [TodoController::class, 'edit'])->name('todos.edit');
Route::delete('/todos/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy');