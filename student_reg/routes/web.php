<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', [StudentController::class, 'studentForm'])->name('register');
Route::post('/add-student', [StudentController::class, 'addStudent']);