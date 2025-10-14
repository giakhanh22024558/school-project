<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\Manage\ExerciseController as ManageExerciseController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('dashboard');
});

// Exercises - creation routes must be defined before the parameterized route
Route::get('/exercises', [ManageExerciseController::class, 'index'])->name('exercises.index');
Route::get('/exercises/create', [ManageExerciseController::class, 'create'])->name('exercises.create');
Route::get('/exercises/{id}', [ManageExerciseController::class, 'edit'])->name('exercises.edit');
Route::post('/exercises', [ManageExerciseController::class, 'store'])->name('exercises.store');
Route::put('/exercises/update/{id}', [ManageExerciseController::class, 'update'])->name('exercises.update');
Route::delete('/exercises/destroy/{id}', [ManageExerciseController::class, 'destroy'])->name('exercises.destroy');
// Route::post('/exercises/{quiz}/check', [ManageExerciseController::class, 'check'])->name('exercises.check');
// Route::post('/exercises/{quiz}/run', [ManageExerciseController::class, 'run'])->name('exercises.run');

