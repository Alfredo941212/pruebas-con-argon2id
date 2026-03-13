<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Demo Hashing Argon2id</title>
    <style>
        *{box-sizing:border-box}
        body{
            margin:0;
            font-family:Arial, sans-serif;
            min-height:100vh;
            background:linear-gradient(135deg,#020617,#0f172a,#1d4ed8);
            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;
        }
        .bg{
            position:fixed;
            inset:0;
            background:
                radial-gradient(circle at 20% 20%, rgba(34,197,94,.15), transparent 25%),
                radial-gradient(circle at 80% 30%, rgba(59,130,246,.18), transparent 25%),
                radial-gradient(circle at 50% 80%, rgba(239,68,68,.15), transparent 25%);
            animation: floatBg 8s ease-in-out infinite alternate;
        }
        @keyframes floatBg{
            from{transform:scale(1) translateY(0)}
            to{transform:scale(1.08) translateY(-10px)}
        }
        .card{
            position:relative;
            z-index:2;
            width:min(900px,90%);
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.12);
            border-radius:24px;
            padding:40px;
            backdrop-filter:blur(10px);
            box-shadow:0 20px 60px rgba(0,0,0,.35);
            text-align:center;
            animation:fadeUp .8s ease;
        }
        @keyframes fadeUp{
            from{opacity:0; transform:translateY(25px)}
            to{opacity:1; transform:translateY(0)}
        }
        h1{
            margin:0 0 10px;
            font-size:2.3rem;
        }
        p{
            font-size:1.05rem;
            color:#dbeafe;
            line-height:1.7;
            max-width:760px;
            margin:0 auto 28px;
        }
        .grid{
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:18px;
            margin-top:25px;
        }
        a.btn{
            display:block;
            text-decoration:none;
            padding:16px;
            border-radius:14px;
            font-weight:bold;
            transition:.25s ease;
        }
        .vuln{
            background:#ef4444;
            color:white;
        }
        .safe{
            background:#22c55e;
            color:white;
        }
        .reg{
            background:#2563eb;
            color:white;
            grid-column:1 / -1;
        }
        a.btn:hover{
            transform:translateY(-3px);
            box-shadow:0 12px 24px rgba(0,0,0,.25);
        }
        .tag{
            display:inline-block;
            margin-bottom:14px;
            padding:8px 14px;
            border-radius:999px;
            background:rgba(255,255,255,.12);
            font-size:.9rem;
            color:#bfdbfe;
        }
        @media(max-width:700px){
            .grid{grid-template-columns:1fr}
            .reg{grid-column:auto}
            h1{font-size:1.8rem}
        }
    </style>
</head>
<body>
    <div class="bg"></div>

    <div class="card">
        <div class="tag">Práctica comparativa de seguridad</div>
        <h1>Demostración de hashing de contraseñas con Argon2id en Laravel</h1>
        <p>
            Este sistema compara dos enfoques de autenticación:
            un inicio de sesión vulnerable que almacena contraseñas en texto plano,
            y un inicio de sesión seguro que utiliza hashing con Argon2id.
        </p>

        <div class="grid">
            <a class="btn vuln" href="{{ route('login.inseguro') }}">Ir al login vulnerable</a>
            <a class="btn safe" href="{{ route('login.seguro') }}">Ir al login seguro</a>
            <a class="btn reg" href="{{ route('registro.demo') }}">Ir al registro de usuarios</a>
        </div>
    </div>
</body>
</html>