<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Acceso') — Marketplace</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --bg:#0d0f14; --bg2:#13161e; --bg3:#1a1e28; --border:#252a38; --accent:#6c63ff; --text:#e8eaf0; --muted:#6b7280; }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:grid;place-items:center;padding:20px;}
        body::before{content:'';position:fixed;inset:0;background:radial-gradient(ellipse 80% 60% at 50% -10%,#6c63ff18,transparent);pointer-events:none;}

        .auth-box{width:100%;max-width:460px;}
        .auth-logo{text-align:center;margin-bottom:36px;}
        .auth-logo h1{font-family:'Syne',sans-serif;font-size:28px;font-weight:800;}
        .auth-logo h1 span{color:var(--accent);}
        .auth-logo p{color:var(--muted);font-size:14px;margin-top:6px;}

        .auth-card{background:var(--bg2);border:1px solid var(--border);border-radius:16px;padding:36px;}
        .auth-tabs{display:flex;gap:4px;background:var(--bg3);border-radius:10px;padding:4px;margin-bottom:28px;}
        .auth-tab{flex:1;text-align:center;padding:9px;border-radius:8px;font-size:13px;font-weight:500;color:var(--muted);text-decoration:none;transition:all .2s;}
        .auth-tab.active{background:var(--bg2);color:var(--text);box-shadow:0 1px 4px #0004;}

        .form-group{display:flex;flex-direction:column;gap:6px;margin-bottom:16px;}
        label{font-size:13px;color:var(--muted);font-weight:500;}
        input{background:var(--bg3);border:1px solid var(--border);border-radius:8px;color:var(--text);padding:11px 14px;font-size:14px;font-family:'DM Sans',sans-serif;outline:none;transition:border-color .2s;width:100%;}
        input:focus{border-color:var(--accent);}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px;}

        .btn-submit{width:100%;padding:13px;background:var(--accent);color:#fff;border:none;border-radius:10px;font-size:15px;font-weight:600;cursor:pointer;font-family:'Syne',sans-serif;transition:all .2s;margin-top:8px;}
        .btn-submit:hover{background:#5a52e0;transform:translateY(-1px);}
        .btn-submit:active{transform:translateY(0);}

        .alert{padding:12px 16px;border-radius:8px;font-size:13px;margin-bottom:16px;}
        .alert-error{background:#e74c3c15;border:1px solid #e74c3c44;color:#e74c3c;}
        .divider{text-align:center;color:var(--muted);font-size:12px;margin:16px 0;position:relative;}
        .divider::before,.divider::after{content:'';position:absolute;top:50%;width:42%;height:1px;background:var(--border);}
        .divider::before{left:0;} .divider::after{right:0;}

        @media(max-width:480px){.form-row{grid-template-columns:1fr;}.auth-card{padding:24px;}}
    </style>
</head>
<body>
<div class="auth-box">
    <div class="auth-logo">
        <h1>Market<span>place</span></h1>
        <p>Panel de vendedores</p>
    </div>
    <div class="auth-card">
        <div class="auth-tabs">
            <a href="{{ route('marketplace.login') }}" class="auth-tab {{ request()->routeIs('marketplace.login') ? 'active' : '' }}">Iniciar sesión</a>
            <a href="{{ route('marketplace.register') }}" class="auth-tab {{ request()->routeIs('marketplace.register') ? 'active' : '' }}">Registrarse</a>
        </div>
        @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
        @if(isset($errors) && $errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
        @yield('content')
    </div>
</div>
</body>
</html>
