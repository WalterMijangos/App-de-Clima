<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Clima APP</title>
</head>
<body>

<h1>🌥️Mi clima Actual </h1>

<button onclick="getLocation()">Obtener Clima</button>

<div id="result"></div>

<script>
    
    //funcion para obtener la ubicacion del usuario actual
   function getLocation() {
    navigator.geolocation.getCurrentPosition(sendPosition); //llama la funcion de enviarposicion al servidor 
}

//funcion para enviar la posicion al servidor y obtener el clima actual de la ubicacion del usuario
function sendPosition(position) {
    fetch("/weather", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content //agrega el token de seguridad para evitar ataques CSRF
        },
        body: JSON.stringify({
            latitude: position.coords.latitude, //envia en json la latitud de la ubicacion
            longitude: position.coords.longitude //envia la loongitud de la ubicaion
        })
    })
    .then(res => res.json()) // aqui esta para recibir la respuesta del servidor en formato json
    //aqui se reciben los datos del servidor del clima y se renderiazan en html el resultado del clima actual de la ubnicacion
    .then(data => {
        document.getElementById("result").innerHTML = `
            <p>🌡 Temperatura: ${data.temp} °C</p>
            <p>💧 Humedad: ${data.humidity} %</p>
            <p>🌬 Viento: ${data.wind} km/h</p>
            <p>⛅ Estado: ${data.weather}</p>
        `;
    });
}
</script>
</body>
</html>