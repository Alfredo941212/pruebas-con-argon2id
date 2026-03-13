<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Inseguro</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            background:#111827;
            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            min-height:100vh;
            margin:0;
        }
        .card{
            background:#1f2937;
            padding:40px;
            border-radius:20px;
            width:500px;
            text-align:center;
            box-shadow:0 20px 50px rgba(0,0,0,.35);
        }
        .badge{
            display:inline-block;
            background:#ef4444;
            padding:8px 14px;
            border-radius:999px;
            margin-bottom:15px;
            font-weight:bold;
        }
        a{
            display:inline-block;
            margin-top:18px;
            color:#93c5fd;
            text-decoration:none;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="badge">Modo vulnerable</div>
        <h1>Acceso concedido</h1>
        <p>Este módulo compara contraseñas en texto plano y representa una mala práctica de seguridad.</p>
        <a href="{{ url('/') }}">Volver al inicio</a>
    </div>
</body>
</html>