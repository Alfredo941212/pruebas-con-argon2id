<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Vulnerable</title>
    <style>
        body{
            font-family:Arial, sans-serif;
            background:#111827;
            color:#fff;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            margin:0;
        }
        .box{
            width:420px;
            background:#1f2937;
            padding:30px;
            border-radius:18px;
            box-shadow:0 10px 30px rgba(0,0,0,.35);
        }
        input,button{
            width:100%;
            padding:12px;
            margin-top:12px;
            border:none;
            border-radius:10px;
            box-sizing:border-box;
        }
        button{
            background:#ef4444;
            color:#fff;
            font-weight:bold;
            cursor:pointer;
        }
        .error{color:#fca5a5;margin-top:10px;}
        .success{color:#86efac;margin-top:10px;}
        a{color:#93c5fd;text-decoration:none;}
    </style>
</head>
<body>
<div class="box">
    <h2>Inicio de sesión vulnerable</h2>
    <p>Comparación directa de contraseña en texto plano.</p>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.inseguro.post') }}">
        @csrf
        <input type="email" name="email" placeholder="Correo" required>
        <input type="text" name="password" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
    </form>

    <p style="margin-top:15px;"><a href="{{ route('registro.demo') }}">Volver</a></p>
</div>
</body>
</html>