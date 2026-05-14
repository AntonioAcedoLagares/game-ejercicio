<?php

use App\Http\Controllers\Api\EspecieController;
use App\Http\Controllers\Api\GameCotroller;
use App\Http\Controllers\Api\EmpresaController;
use App\Http\Controllers\Api\PlataformController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/games', [GameCotroller::class, 'index']);
Route::get('/games/recientes', [GameCotroller::class, 'recientes']);
Route::get('/games/{id}', [GameCotroller::class, 'show']);
Route::post('/games', [GameCotroller::class, 'store']);
Route::put('/games/{id}', [GameCotroller::class, 'update']);
Route::delete('/games/{id}', [GameCotroller::class, 'destroy']);
Route::patch('/games/{id}/asignar-empresa', [GameCotroller::class, 'asignarEmpresa']);
Route::post('/games/{id}/asignar-plataforma', [GameCotroller::class, 'asignarPlataforma']);

Route::get('/empresas', [EmpresaController::class, 'index']);
Route::get('/empresas/{id}', [EmpresaController::class, 'show']);
Route::post('/empresas', [EmpresaController::class, 'store']);
Route::put('/empresas/{id}', [EmpresaController::class, 'update']);
Route::delete('/empresas/{id}', [EmpresaController::class, 'destroy']);

Route::get('/plataformas',[PlataformController::class, 'index']);
Route::get('/plataformas/{id}',[PlataformController::class, 'show']);
Route::post('/plataformas',[PlataformController::class, 'store']);
Route::delete('/plataformas/{id}',[PlataformController::class, 'destroy']);

Route::get('/personajes',[EspecieController::class, 'index']);
Route::get('/personajes/{id}',[EspecieController::class, 'show']);
Route::post('/personajes',[EspecieController::class, 'store']);
Route::put('/personajes/{id}',[EspecieController::class, 'update']);
Route::delete('/personajes/{id}',[EspecieController::class, 'destroy']);

