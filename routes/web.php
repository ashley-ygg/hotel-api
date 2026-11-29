<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'catalogo')->name('catalogo');
Route::view('/login', 'login')->name('login');
Route::view('/registro', 'registro');

Route::view('/panel', 'panel.inicio');
Route::view('/panel/habitaciones', 'panel.habitaciones');
Route::view('/panel/huespedes', 'panel.huespedes');
Route::view('/panel/servicios', 'panel.servicios');
Route::view('/panel/reservaciones', 'panel.reservaciones');