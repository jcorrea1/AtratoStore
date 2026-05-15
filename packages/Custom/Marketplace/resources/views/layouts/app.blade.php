<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel de Vendedor') — Marketplace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0d0f14; --bg2: #13161e; --bg3: #1a1e28; --border: #252a38;
            --accent: #6c63ff; --green: #2ecc71; --yellow: #f1c40f; --red: #e74c3c;
            --text: #e8eaf0; --muted: #6b7280; --radius: 12px; --sidebar-w: 240px;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; }

        .sidebar { width: var(--sidebar-w); background: var(--bg2); border-right: 1px solid var(--border); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; height: 100vh; z-index: 100; transition: transform .3s; }
        .sidebar-logo { padding: 28px 24px 20px; font-family: 'Syne', sans-serif; font-size: 20px; font-weight: 800; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 10px; }
        .sidebar-logo span { color: var(--accent); }
        .sidebar-nav { flex: 1; padding: 20px 12px; display: flex; flex-direction: column; gap: 4px; overflow-y: auto; }
        .nav-section { font-size: 10px; letter-spacing: .12em; text-transform: uppercase; color: var(--muted); padding: 16px 12px 6px; }
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 10px 14px; border-radius: 8px; color: var(--muted); text-decoration: none; font-size: 14px; font-weight: 500; transition: all .2s; border: none; background: none; cursor: pointer; width: 100%; }
        .nav-item:hover, .nav-item.active { background: var(--bg3); color: var(--text); }
        .nav-item.active { border-left: 3px solid var(--accent); padding-left: 11px; }
        .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }
        .sidebar-footer { padding: 16px 12px; border-top: 1px solid var(--border); }
        .seller-badge { display: flex; align-items: center; gap: 10px; padding: 10px 12px; background: var(--bg3); border-radius: 8px; }
        .seller-avatar { width: 34px; height: 34px; background: var(--accent); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-family: 'Syne', sans-serif; font-weight: 700; font-size: 14px; color: #fff; flex-shrink: 0; }
        .seller-name { font-size: 13px; font-weight: 500; line-height: 1.2; }
        .seller-status { font-size: 11px; color: var(--green); }

        .main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .topbar { height: 64px; background: var(--bg2); border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; padding: 0 32px; position: sticky; top: 0; z-index: 50; }
        .topbar-title { font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 700; }
        .topbar-actions { display: flex; align-items: center; gap: 12px; }

        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 9px 18px; border-radius: var(--radius); font-size: 13px; font-weight: 500; cursor: pointer; border: none; text-decoration: none; transition: all .2s; font-family: 'DM Sans', sans-serif; }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-primary:hover { background: #5a52e0; transform: translateY(-1px); }
        .btn-ghost { background: transparent; color: var(--muted); border: 1px solid var(--border); }
        .btn-ghost:hover { color: var(--text); border-color: var(--accent); }
        .btn-danger { background: #e74c3c22; color: var(--red); border: 1px solid #e74c3c44; }
        .btn-sm { padding: 6px 12px; font-size: 12px; }

        .page-content { padding: 32px; flex: 1; }
        .card { background: var(--bg2); border: 1px solid var(--border); border-radius: var(--radius); }
        .card-header { padding: 20px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-title { font-family: 'Syne', sans-serif; font-size: 15px; font-weight: 700; }
        .card-body { padding: 24px; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 28px; }
        .stat-card { background: var(--bg2); border: 1px solid var(--border); border-radius: var(--radius); padding: 22px 24px; position: relative; overflow: hidden; }
        .stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: var(--c, var(--accent)); }
        .stat-label { font-size: 12px; color: var(--muted); text-transform: uppercase; letter-spacing: .06em; margin-bottom: 8px; }
        .stat-value { font-family: 'Syne', sans-serif; font-size: 28px; font-weight: 800; }
        .stat-sub { font-size: 12px; color: var(--muted); margin-top: 4px; }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; padding: 12px 16px; font-size: 11px; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); border-bottom: 1px solid var(--border); font-weight: 500; }
        td { padding: 14px 16px; border-bottom: 1px solid var(--border); }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: var(--bg3); }

        .badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-green  { background: #2ecc7122; color: var(--green); }
        .badge-yellow { background: #f1c40f22; color: var(--yellow); }
        .badge-red    { background: #e74c3c22; color: var(--red); }
        .badge-blue   { background: #3498db22; color: #3498db; }
        .badge-gray   { background: #6b728022; color: #9ca3af; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        label { font-size: 13px; color: var(--muted); font-weight: 500; }
        input, select, textarea { background: var(--bg3); border: 1px solid var(--border); border-radius: 8px; color: var(--text); padding: 10px 14px; font-size: 14px; font-family: 'DM Sans', sans-serif; outline: none; transition: border-color .2s; width: 100%; }
        input:focus, select:focus, textarea:focus { border-color: var(--accent); }
        textarea { resize: vertical; min-height: 100px; }

        .alert { padding: 14px 18px; border-radius: 8px; font-size: 14px; margin-bottom: 20px; }
        .alert-success { background: #2ecc7115; border: 1px solid #2ecc7144; color: var(--green); }
        .alert-error   { background: #e74c3c15; border: 1px solid #e74c3c44; color: var(--red); }

        .empty-state { text-align: center; padding: 60px 20px; color: var(--muted); }
        .empty-state svg { width: 48px; height: 48px; margin: 0 auto 16px; opacity: .3; }
        .empty-state h3 { font-family: 'Syne', sans-serif; font-size: 16px; color: var(--text); margin-bottom: 8px; }

        .menu-toggle { display: none; background: none; border: none; color: var(--text); cursor: pointer; padding: 8px; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); box-shadow: 0 0 40px #000a; }
            .main { margin-left: 0; }
            .menu-toggle { display: flex; }
            .form-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .page-content { padding: 20px 16px; }
        }
        #loader { position:fixed; inset:0; background:rgba(13,15,20,.75); z-index:999; display:none; align-items:center; justify-content:center; }
        #loader.show { display:flex; }
        .spinner { width:40px; height:40px; border:3px solid var(--border); border-top-color:var(--accent); border-radius:50%; animation:spin .7s linear infinite; }
        @keyframes spin { to { transform:rotate(360deg); } }
    </style>
    @stack('styles')
</head>
<body>
<div id="loader"><div class="spinner"></div></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="22"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
        Market<span>place</span>
    </div>
    <nav class="sidebar-nav">
        <span class="nav-section">Principal</span>
        <a href="{{ route('marketplace.dashboard') }}" class="nav-item {{ request()->routeIs('marketplace.dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
            Dashboard
        </a>
        <span class="nav-section">Mi Tienda</span>
        <a href="{{ route('marketplace.products.index') }}" class="nav-item {{ request()->routeIs('marketplace.products*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/></svg>
            Productos
        </a>
        <a href="{{ route('marketplace.orders.index') }}" class="nav-item {{ request()->routeIs('marketplace.orders*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
            Pedidos
        </a>
        <a href="{{ route('marketplace.commissions.index') }}" class="nav-item {{ request()->routeIs('marketplace.commissions*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 100 7h5a3.5 3.5 0 110 7H6"/></svg>
            Comisiones
        </a>
        <span class="nav-section">Cuenta</span>
        <a href="{{ route('marketplace.profile') }}" class="nav-item {{ request()->routeIs('marketplace.profile') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Mi Perfil
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="seller-badge">
            <div class="seller-avatar">{{ strtoupper(substr(session('seller_shop_name','V'),0,1)) }}</div>
            <div>
                <div class="seller-name">{{ Str::limit(session('seller_shop_name','Mi Tienda'),18) }}</div>
                <div class="seller-status">● Activo</div>
            </div>
        </div>
        <form method="POST" action="{{ route('marketplace.logout') }}" style="margin-top:8px">
            @csrf
            <button type="submit" class="btn btn-ghost" style="width:100%;justify-content:center">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Cerrar sesión
            </button>
        </form>
    </div>
</aside>

<div class="main">
    <header class="topbar">
        <div style="display:flex;align-items:center;gap:14px">
            <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="22"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <span class="topbar-title">@yield('page-title','Dashboard')</span>
        </div>
        <div class="topbar-actions">@yield('topbar-actions')</div>
    </header>
    <main class="page-content">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
        @yield('content')
    </main>
</div>

<script>
function showLoader(){document.getElementById('loader').classList.add('show');}
document.addEventListener('click',e=>{
    const s=document.getElementById('sidebar');
    if(window.innerWidth<=768&&!s.contains(e.target)&&!e.target.closest('.menu-toggle'))s.classList.remove('open');
});
</script>
@stack('scripts')
</body>
</html>
