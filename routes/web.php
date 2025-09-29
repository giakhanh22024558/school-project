<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExerciseController;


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

Route::get('/exercises', [ExerciseController::class, 'index'])->name('exercises.index');
Route::get('/exercises/{quiz}', [ExerciseController::class, 'show'])->name('exercises.show');
Route::post('/exercises/{quiz}/check', [ExerciseController::class, 'check'])->name('exercises.check');
Route::post('/exercises/{quiz}/run', [ExerciseController::class, 'run'])->name('exercises.run');
