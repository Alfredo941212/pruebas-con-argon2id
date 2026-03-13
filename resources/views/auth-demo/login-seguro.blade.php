<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Seguro Argon2id</title>
    <style>
        body{
            font-family:Arial, sans-serif;
            background:linear-gradient(135deg,#0f172a,#2563eb);
            color:#fff;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            margin:0;
        }
        .box{
            width:420px;
            background:rgba(255,255,255,.10);
            backdrop-filter:blur(8px);
            padding:30px;
            border-radius:18px;
            box-shadow:0 10px 30px rgba(0,0,0,.35);
            animation:subir .7s ease;
        }
        @keyframes subir{
            from{opacity:0;transform:translateY(20px);}
            to{opacity:1;transform:translateY(0);}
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
            background:#22c55e;
            color:#fff;
            font-weight:bold;
            cursor:pointer;
        }
        .error{color:#fecaca;margin-top:10px;}
        .success{color:#bbf7d0;margin-top:10px;}
        a{color:#bfdbfe;text-decoration:none;}
    </style>
</head>
<body>
<div class="box">
    <h2>Inicio de sesión seguro</h2>
    <p>Protegido con Argon2id y autenticación de Laravel.</p>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.seguro.post') }}">
        @csrf
        <input type="email" name="email" placeholder="Correo" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
    </form>

    <p style="margin-top:15px;"><a href="{{ route('registro.demo') }}">Volver</a></p>
</div>
</body>
</html>