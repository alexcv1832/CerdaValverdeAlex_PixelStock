<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleatController;
use App\Http\Controllers\ProducteController;
use App\Http\Controllers\CategoriaController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/empleats', [EmpleatController::class, 'index'])->name('empleats.index');

Route::get('/empleats/departament/{departament}', [EmpleatController::class, 'perDepartament'])->name('empleats.departament');

Route::middleware('auth')->group(function () {

    Route::get('/productes/plataforma/{plataforma}', [ProducteController::class, 'perPlataforma'])->name('productes.plataforma');

    Route::get('/productes', [ProducteController::class, 'index'])->name('productes.index');

    Route::get('/categories', [CategoriaController::class, 'index'])
        ->name('categories.index');

    Route::get('/categories/{categoria}', [CategoriaController::class, 'show'])
        ->name('categories.show');
});
