<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ControllerContacto;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello-word', function () {
    return view('hola');
}); 
Route::resource('contactos', ControllerContacto::class);
