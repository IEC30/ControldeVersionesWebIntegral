<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hola haz iniciado sesion correctamente</title>
</head>
<body>
    <div class="container-user-info">
        <div class="card">
            @auth 

            <h2> Usuario autenticado</h2>
            @if (Auth::user()->avatar)
            <img src="{{ Auth::user()->avatar }}" alt="Avatar">
            @endif

            <h3>{{ Auth::user()->name }}</h3>

            <p>{{  Auth::user()->email }}</p>

            <p>
                ID Usuarios {{ Auth::user()->id }}
            </p>

            <br>



            @endauth
        </div>
    </div>
    
</body>
</html>