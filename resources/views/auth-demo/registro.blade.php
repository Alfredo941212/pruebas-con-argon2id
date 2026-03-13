<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro Demo</title>
    <style>
        body{
            font-family:Arial, sans-serif;
            background:linear-gradient(135deg,#0f172a,#1e293b);
            color:#fff;
            margin:0;
            padding:40px;
        }
        .container{
            max-width:1100px;
            margin:auto;
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:30px;
        }
        .card{
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.15);
            border-radius:18px;
            padding:25px;
            box-shadow:0 10px 30px rgba(0,0,0,.25);
        }
        h1,h2{margin-top:0}
        input{
            width:100%;
            padding:12px;
            margin-top:10px;
            border-radius:10px;
            border:none;
            outline:none;
            box-sizing:border-box;
        }
        button{
            width:100%;
            padding:12px;
            margin-top:15px;
            border:none;
            border-radius:10px;
            color:#fff;
            font-weight:bold;
            cursor:pointer;
        }
        .danger{background:#ef4444;}
        .safe{background:#22c55e;}
        .links{
            max-width:1100px;
            margin:20px auto 0;
            text-align:center;
        }
        a{
            color:#93c5fd;
            text-decoration:none;
            margin:0 10px;
        }
    </style>
</head>
<body>

<h1 style="text-align:center;">Demostración de hashing con Argon2id en Laravel</h1>

<div class="container">
    <div class="card">
        <h2>Registro vulnerable</h2>
        <p>Guarda la contraseña en texto plano.</p>

        <form method="POST" action="{{ route('registro.inseguro') }}">
            @csrf
            <input type="text" name="name" placeholder="Nombre" required>
            <input type="email" name="email" placeholder="Correo" required>
            <input type="text" name="password" placeholder="Contraseña" required>
            <button class="danger" type="submit">Registrar usuario vulnerable</button>
        </form>
    </div>

    <div class="card">
        <h2>Registro seguro</h2>
        <p>Guarda la contraseña con Argon2id.</p>

        <form method="POST" action="{{ route('registro.seguro') }}">
            @csrf
            <input type="text" name="name" placeholder="Nombre" required>
            <input type="email" name="email" placeholder="Correo" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <input type="password" name="password_confirmation" placeholder="Confirmar contraseña" required>
            <button class="safe" type="submit">Registrar usuario seguro</button>
        </form>
    </div>
</div>

<div class="links">
    <a href="{{ route('login.inseguro') }}">Ir al login vulnerable</a>
    <a href="{{ route('login.seguro') }}">Ir al login seguro</a>
</div>

</body>
</html>