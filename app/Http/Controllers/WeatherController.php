<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    //funcion para mostrar la vista principal del clima
    public function index()
    {
        return view('weather');
    }

    //funcion para obtener el clima actual de la ubicacion del usuario
    public function getWeather(Request $request)
    {
        //obtener la latitud y longitud de la ubicacion del usuario desde la peticion
        $lat = $request->latitude;
        $lon = $request->longitude;

        //aqui se hace la peticion a la api de open-meteo para obtener el clima actual de la ubicacion del usuario
        $response = Http::get("https://api.open-meteo.com/v1/forecast", [
            'latitude' => $lat,
            'longitude' => $lon,
            'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
            'timezone' => 'auto'
        ]);

        $data = $response->json();

        //aqui se retorna la respuesta en formato json con los datos del clima actual de la ubicacion del usuario
        return response()->json([
            "temp" => $data["current"]["temperature_2m"],
            "humidity" => $data["current"]["relative_humidity_2m"],
            "wind" => $data["current"]["wind_speed_10m"],
            "weather" => $data["current"]["weather_code"]
        ]);
    }
}
