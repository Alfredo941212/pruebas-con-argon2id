<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Seguro</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            background:linear-gradient(135deg,#052e16,#166534,#1d4ed8);
            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            min-height:100vh;
            margin:0;
        }
        .card{
            background:rgba(255,255,255,.10);
            backdrop-filter:blur(10px);
            padding:40px;
            border-radius:20px;
            width:520px;
            text-align:center;
            box-shadow:0 20px 50px rgba(0,0,0,.35);
        }
        .badge{
            display:inline-block;
            background:#22c55e;
            padding:8px 14px;
            border-radius:999px;
            margin-bottom:15px;
            font-weight:bold;
        }
        a{
            display:inline-block;
            margin-top:18px;
            color:#dbeafe;
            text-decoration:none;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="badge">Modo seguro</div>
        <h1>Acceso concedido</h1>
        <p>Este módulo protege la contraseña mediante hashing con Argon2id antes de almacenarla.</p>
        <a href="{{ url('/') }}">Volver al inicio</a>
    </div>
</body>
</html>