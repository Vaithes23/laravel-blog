<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', [App\Http\Controllers\PostController::class, 'index']);
Route::post('/store', [App\Http\Controllers\PostController::class, 'store']);
Route::get('/posts/{id}', [App\Http\Controllers\PostController::class, 'show']);
Route::put('/update/{id}', [App\Http\Controllers\PostController::class, 'update']);
Route::delete('/delete/{id}', [App\Http\Controllers\PostController::class, 'destroy']);

Route::get('/dashboard', function () {
    return redirect('/');
})->middleware(['auth', 'verified'])->name('dashboard');


require __DIR__.'/auth.php';