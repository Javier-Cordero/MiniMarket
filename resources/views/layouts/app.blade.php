<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Minimarket') · Minimarket</title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; background: #f3f4f6; color: #111827; }
        a { color: #1d4ed8; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; padding: 14px 24px; background: #111827; color: #f9fafb; }
        .brand { color: #fff; font-size: 1.1rem; font-weight: 700; text-decoration: none; }
        .topbar nav { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
        .topbar nav a, .topbar nav button { color: #e5e7eb; font: inherit; text-decoration: none; background: none; border: 0; cursor: pointer; padding: 0; }
        .topbar nav a:hover, .topbar nav button:hover { color: #fff; }
        .container { width: min(1100px, calc(100% - 32px)); margin: 32px auto; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 24px; box-shadow: 0 8px 24px rgba(15, 23, 42, .06); }
        .auth-card { max-width: 420px; margin: 8vh auto 0; }
        h1, h2 { margin-top: 0; }
        h1 { font-size: 1.7rem; }
        .muted { color: #6b7280; }
        .toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 18px; }
        .search { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; margin-bottom: 16px; }
        .search input { min-width: 240px; }
        .btn { display: inline-block; border: 1px solid #1d4ed8; border-radius: 8px; background: #1d4ed8; color: #fff; padding: 9px 14px; font: inherit; font-weight: 600; text-decoration: none; cursor: pointer; }
        .btn:hover { background: #1e40af; }
        .btn-secondary { background: #fff; color: #1f2937; border-color: #d1d5db; }
        .btn-secondary:hover { background: #f9fafb; }
        .btn-danger { background: #b91c1c; border-color: #b91c1c; }
        .btn-danger:hover { background: #991b1b; }
        .btn-small { padding: 6px 10px; font-size: .875rem; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 11px 12px; border-bottom: 1px solid #e5e7eb; text-align: left; vertical-align: middle; }
        th { background: #f9fafb; font-size: .8rem; letter-spacing: .04em; text-transform: uppercase; color: #4b5563; }
        tr:last-child td { border-bottom: 0; }
        .actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .actions form { margin: 0; }
        .badge { display: inline-block; border-radius: 999px; padding: 4px 9px; font-size: .78rem; font-weight: 700; }
        .badge-on { background: #dcfce7; color: #166534; }
        .badge-off { background: #fee2e2; color: #991b1b; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-neutral { background: #e5e7eb; color: #374151; }
        .alert { border-radius: 9px; padding: 12px 14px; margin-bottom: 16px; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert ul { margin: 0; padding-left: 20px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .form-grid .full { grid-column: 1 / -1; }
        .field { display: flex; flex-direction: column; gap: 6px; }
        .field label { font-weight: 600; font-size: .92rem; }
        input, select, textarea { width: 100%; border: 1px solid #d1d5db; border-radius: 8px; padding: 10px 12px; font: inherit; background: #fff; }
        input:focus, select:focus, textarea:focus { outline: 2px solid #bfdbfe; border-color: #2563eb; }
        textarea { min-height: 90px; resize: vertical; }
        .field-error { color: #b91c1c; font-size: .84rem; }
        .form-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-top: 20px; }
        .pagination { margin-top: 18px; }
        .pagination svg { width: 16px; height: 16px; }
        .pagination a, .pagination span { display: inline-block; margin: 0 3px; padding: 6px 10px; border: 1px solid #d1d5db; border-radius: 7px; text-decoration: none; }
        .detail-list { display: grid; grid-template-columns: max-content 1fr; gap: 10px 18px; }
        .detail-list dt { font-weight: 600; color: #4b5563; }
        .detail-list dd { margin: 0; }
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; margin: 18px 0; }
        .stat { border: 1px solid #e5e7eb; border-radius: 10px; padding: 14px; background: #f9fafb; }
        .stat span { display: block; color: #6b7280; font-size: .82rem; text-transform: uppercase; letter-spacing: .04em; }
        .stat strong { display: block; margin-top: 5px; font-size: 1.3rem; }
        .note { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a; border-radius: 9px; padding: 10px 12px; margin-bottom: 16px; }
        .inline-form { display: flex; gap: 8px; align-items: flex-end; flex-wrap: wrap; }
        .inline-form .field { min-width: 150px; }
        .line-table td { padding: 8px; }
        .line-table th { white-space: nowrap; }
        .line-table input, .line-table select { min-width: 90px; }
        .line-table .product-cell { min-width: 230px; }
        .pos-layout { display: grid; grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr); gap: 20px; align-items: start; }
        .summary-box { border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px; background: #f9fafb; }
        .summary-row { display: flex; justify-content: space-between; gap: 12px; padding: 6px 0; }
        .summary-row.total { border-top: 1px solid #d1d5db; margin-top: 6px; padding-top: 12px; font-size: 1.2rem; font-weight: 700; }
        .summary-row.change { color: #166534; font-weight: 700; }
        .readonly-value { padding: 10px 12px; border: 1px solid #e5e7eb; border-radius: 8px; background: #f3f4f6; }
        @media (max-width: 900px) { .pos-layout { grid-template-columns: 1fr; } }
        @media (max-width: 720px) { .form-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('dashboard') }}">Minimarket</a>

        @auth
            <nav>
                <a href="{{ route('dashboard') }}">Panel</a>

                @if (in_array(auth()->user()->rol?->nombre, ['PROPIETARIO', 'ADMINISTRADOR', 'ENCARGADO_ALMACEN'], true))
                    <a href="{{ route('inventario.index') }}">Inventario</a>
                    <a href="{{ route('proveedores.index') }}">Proveedores</a>
                    <a href="{{ route('compras.index') }}">Compras</a>
                    <a href="{{ route('recepciones.index') }}">Recepciones</a>
                @endif

                @if (in_array(auth()->user()->rol?->nombre, ['PROPIETARIO', 'ADMINISTRADOR', 'CAJERO'], true))
                    <a href="{{ route('ventas.index') }}">Ventas</a>
                    <a href="{{ route('caja.index') }}">Caja</a>
                    <a href="{{ route('clientes.index') }}">Clientes</a>
                @endif

                @if (in_array(auth()->user()->rol?->nombre, ['PROPIETARIO', 'ADMINISTRADOR'], true))
                    <a href="{{ route('productos.index') }}">Productos</a>
                    <a href="{{ route('categorias.index') }}">Categorías</a>
                    <a href="{{ route('marcas.index') }}">Marcas</a>
                    <a href="{{ route('unidades.index') }}">Unidades</a>
                    <a href="{{ route('usuarios.index') }}">Usuarios</a>
                @endif

                <span class="muted">{{ auth()->user()->nombre }} · {{ auth()->user()->rol?->nombre }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Salir</button>
                </form>
            </nav>
        @endauth
    </header>

    <main class="container">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
