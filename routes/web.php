<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\WeatherController;

Route::get('/', [WeatherController::class, 'index']); //ruta para mostrar la vista principal del clima
Route::post('/weather', [WeatherController::class, 'getWeather']); //ruta para obtener el clima actual de la ubicacion del usuario