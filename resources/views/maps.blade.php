<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa de Google Maps</title>

    <style>
        #map {
            height: 500px;
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <div style="max-width: 800px; margin: 30px auto; padding: 20px;">
        <h2>Ubicación en el Mapa</h2>

        <button id="btn-ubicacion"
            style="margin-bottom: 15px; padding: 10px 15px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
            Ver mi ubicación actual
        </button>

        <div id="map"></div>
    </div>

    <script>
        let mapa;
        let marcadorUsuario;

        function initMap() {
            const ubicacionPorDefecto = { lat: 20.9522, lng: -97.4074 };
            mapa = new google.maps.Map(document.getElementById("map"), {
                zoom: 14,
                center: ubicacionPorDefecto,
            });

            const botonUbicacion = document.getElementById("btn-ubicacion");
            botonUbicacion.addEventListener("click", () => {

                if (navigator.geolocation) {
                    const opcionesGPS = {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    };

                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            const miPosicion = {
                                lat: position.coords.latitude,
                                lng: position.coords.longitude,
                            };

                            alert(`Tu latitud es: ${miPosicion.lat} \nTu longitud es: ${miPosicion.lng}`);

                            mapa.setCenter(miPosicion);
                            mapa.setZoom(16);

                            if (marcadorUsuario) {
                                marcadorUsuario.setMap(null);
                            }

                            marcadorUsuario = new google.maps.Marker({
                                position: miPosicion,
                                map: mapa,
                                title: "¡Aquí estás tú!"
                            });
                        },
                        (error) => {
                            console.warn(`Error de geolocalización (${error.code}): ${error.message}`);
                            handleLocationError(true);
                        },
                        opcionesGPS 
                    );
                } else {
                    handleLocationError(false);
                }
            });
        }

        function handleLocationError(browserHasGeolocation) {
            alert(
                browserHasGeolocation
                    ? "Error: El servicio de geolocalización falló o denegaste el permiso."
                    : "Error: Tu navegador no soporta geolocalización."
            );
        }
    </script>

    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAG3equX4b0yWkE2fDT2_yGrmop77yue-E&callback=initMap"></script>
    </script>

</body>

</html>