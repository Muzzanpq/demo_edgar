<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello-word', function () {
    return view('hola');
}); 
Route::get('/contacto', [ContactoController::class, 'formularioContacto'])
    ->name('contacto');

Route::post('/recibe-formulario', [ContactoController::class, 'recibeFormulario'])
    ->name('recibe-formulario');