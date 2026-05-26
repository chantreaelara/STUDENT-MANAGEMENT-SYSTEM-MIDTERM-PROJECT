<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return redirect()->route('students.index');
});


Route::get('/students/list', [StudentController::class, 'students'])->name('students.list');

Route::resource('students', StudentController::class);