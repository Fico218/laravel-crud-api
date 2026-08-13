<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::apiResource('students', StudentController::class);
Route::patch('students/{student}', [StudentController::class, 'update']);