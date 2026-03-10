<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ControllerContacto;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello-word', function () {
    return view('hola');
}); 
Route::get('/contacto', [ControllerContacto::class, 'formularioContacto'])
    ->name('contacto');

Route::post('/recibe-formulario', [ControllerContacto::class, 'recibeFormulario'])
    ->name('recibe-formulario');