<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CategoryController;

// Home/Dashboard
Route::get('/', [HomeController::class, 'index'])->name('home'); //->name('home') nickname for route, can be used in views and redirects instead of typing <a href="/">, you can just say <a href="{{ route('home') }}">, and if you change the URL later, you only need to update it in one place (here in web.php) instead of everywhere in your views

// Quick status update route (must be BEFORE the resource route bcuz if you put this below the resource route, Laravel might get confused and think the word "status" is actually an ID number
Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');

// Task resource routes — generates all 7 routes automatically:
// GET    /tasks              → index()
// GET    /tasks/create       → create()
// POST   /tasks              → store()
// GET    /tasks/{id}         → show()
// GET    /tasks/{id}/edit    → edit()
// PUT    /tasks/{id}         → update()
// DELETE /tasks/{id}         → destroy()
Route::resource('tasks', TaskController::class);

// Category resource routes
Route::resource('categories', CategoryController::class);
