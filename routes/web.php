<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionesController;
use App\Http\Controllers\AdivNumController;
use App\Http\Controllers\FactorController;
use App\Http\Controllers\NotasController;
use App\Http\Controllers\TablaController;
use App\Http\Controllers\NumerosController;

Route::get('/adivinar', [AdivNumController::class, 'index']);
Route::post('/adivinar', [AdivNumController::class, 'verificar'])->name('adivinar.verificar');

Route::get('/factorial', [FactorController::class, 'index']);
Route::post('/factorial', [FactorController::class, 'calculate'])->name('factorial.calculate');



Route::get('/notas', [NotasController::class, 'index']);
Route::post('/notas', [NotasController::class, 'verificar'])->name('notas.verificar');

Route::get('/tabla', [TablaController::class, 'index']);
Route::post('/tabla', [TablaController::class, 'mostrar'])->name('tabla.mostrar');

Route::get('/numeros', [NumerosController::class, 'index']);


