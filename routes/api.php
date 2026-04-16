<?php
use App\Http\Controllers\Api\GameCotroller;
use App\Http\Controllers\Api\EmpresaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/games', [GameCotroller::class, 'index']);
Route::get('/games/{id}', [GameCotroller::class, 'show']);
Route::post('/games', [GameCotroller::class, 'store']);
Route::put('/games/{id}', [GameCotroller::class, 'update']);
Route::delete('/games/{id}', [GameCotroller::class, 'destroy']);
Route::patch('/games/{id}/asignar-empresa', [GameCotroller::class, 'asignarEmpresa']);


Route::get('/empresas', [EmpresaController::class, 'index']);
Route::get('/empresas/{id}', [EmpresaController::class, 'show']);
Route::post('/empresas', [EmpresaController::class, 'store']);
Route::put('/empresas/{id}', [EmpresaController::class, 'update']);
Route::delete('/empresas/{id}', [EmpresaController::class, 'destroy']);



