<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\MantenimientoController;





Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::post('/login',[ApiController::class,'login']);

// PROYECTO CONTROLADOR

// USUARIO CONTROLADOR
Route::post('/crearUsuario',[ApiController::class,'crearUsuario']);
Route::post('/editaUsuario',[ApiController::class,'editarUsuario']);


Route::post('/guardarPrediccion',[MantenimientoController::class,'guardarPrediccion']);
Route::get('/listarRevisiones',[MantenimientoController::class,'listarRevisiones']);
Route::post('/listarRevisionesId',[MantenimientoController::class,'listarRevisionesId']);
Route::post('/editarPrediccion',[MantenimientoController::class,'editarPrediccion']);

Route::post('/listarRevisionesFiltro',[MantenimientoController::class,'listarRevisionesFiltro']);




