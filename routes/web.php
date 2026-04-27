<?php

use App\Http\Controllers\MovieController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/',                      [MovieController::class, 'index']);
Route::get('/movie/{id}',            [MovieController::class, 'detail']);
Route::get('/movies/create',         [MovieController::class, 'create']);
Route::post('/movies/store',         [MovieController::class, 'store']);
Route::get('/movies/data',           [MovieController::class, 'data']);
Route::get('/movies/edit/{id}',      [MovieController::class, 'edit']);
Route::post('/movies/{movie}/update',[MovieController::class, 'update'])->name('movies.update');
Route::delete('/movies/{id}',        [MovieController::class, 'destroy'])->name('movies.delete');
