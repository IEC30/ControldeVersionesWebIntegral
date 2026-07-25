<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <a href="{{ route('google.login') }}">
        <button style="background:#4285F4;
        color:white;
        padding:10px 20px;
        border:none;
        border-radius:5px;
        cursor:pointer;">Iniciar sesión con Google
        </button>
    </a>

    <div style="margin-top: 15px;">
        <a href="{{ route('password.request') }}" style="color: #666; text-decoration: none; font-size: 14px; font-family: sans-serif;">
            ¿Olvidaste tu contraseña?
        </a>
    </div>

</body>
</html>