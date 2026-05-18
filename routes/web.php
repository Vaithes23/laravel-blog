<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;



Route::get('/', [PostController::class, 'index']);

Route::get('/posts/{id}', [PostController::class, 'show']);

Route::middleware('auth')->group(function(){

    Route::post('/store', [PostController::class, 'store']);

    Route::put('/update/{id}', [PostController::class, 'update']);

    Route::delete('/delete/{id}', [PostController::class, 'destroy']);

});

Route::get('/dashboard', function () {

    return redirect('/');

})->middleware(['auth', 'verified'])->name('dashboard');



require __DIR__.'/auth.php';