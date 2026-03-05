<!DOCTYPE html>
<html>
<head>
    <title>Directorio de Empleados</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: sans-serif; background: #f5f5f5; }
        nav { background: #1a365d; color: white; padding: 12px 24px;
              display: flex; justify-content: space-between;
              align-items: center; }
        nav a { color: white; text-decoration: none; margin-left: 15px; }
        nav a:hover { text-decoration: underline; }
        main { max-width: 900px; margin: 20px auto; padding: 0 15px; }
        .alert-success { background: #c6f6d5; color: #22543d;
            padding: 12px 20px; border-radius: 6px; margin: 15px auto;
            max-width: 900px; }
        .alert-error { background: #fed7d7; color: #742a2a;
            padding: 12px 20px; border-radius: 6px; margin: 15px auto;
            max-width: 900px; }
        body {
            background: #f7fafc;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 20px;
        }
        input, select {
            padding: 8px;
            width: 100%;
            margin-top: 4px;
            border: 1px solid #b1b6ba;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background: #2b6cb0;
            color: white;
            padding: 10px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 20px;
            font-size: 1em;
        }
        button:hover {
            background: #2c5282;
        }
        .tarjeta {
            background: rgba(164, 122, 122, 0.543);
            max-width: 500px;
            margin: 30px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .campo {
            margin: 12px 0;
            color: #4a5568;
        }
        .campo strong {
            color: #1a365d;
            display: inline-block;
            width: 120px;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.85em;
            font-weight: 600;
        }
        
        .acciones {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
        }
        h1 {
            color: #1a365d;
            text-align: center;
        }
        .contenedor {
            max-width: 900px;
            margin: 0 auto;
        }
        .btn-nuevo {
            display: inline-block;
            background: #5e8dbe;
            color: white;
            padding: 8px 20px;
            border-radius: 4px;
            text-decoration: none;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(201, 139, 139, 0.53);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 9px;
            overflow: hidden;
            margin: 20px auto;
        }
        th {
            background: #1a365d;
            color: white;
            padding: 12px 10px;
            text-align: left;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        tr:hover {
            background: #e0e5ea;
        }
        a {
            margin-bottom: 15px;
            color: #2b6cb0;
            text-decoration: none;
            margin-right: 8px;
            border-block: 2px solid gray;
            padding: 4px 8px;
            border-radius: 4px;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.8em;
            font-weight: 600;
        }
        .badge-activo { background: #7e9485; color: #22543d; border-radius: 12px; }
        .badge-vacaciones { background: #fed7d7; color: #742a2a; border-radius: 12px; }
        .badge-licencia { background: #fefcbf; color: #744210; border-radius: 12px; }
        .btn-danger {
            background: #e53e3e;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav>
        <strong>Directorio de Empleados</strong>
        <div>
            <a href="{{ route('directorio.index') }}">Listado</a>
            <a href="{{ route('directorio.create') }}">Nuevo</a>
        </div>
    </nav>
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif
    <main>
        @yield('content')
    </main>
    
    @stack('scripts')
</body>
</html>