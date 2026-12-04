<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tienda DXN')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <nav class="navbar navbar-dark bg-success mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('catalogo') }}">Tienda DXN</a>
         <div class="d-flex align-items-center">
    <a href="{{ route('catalogo') }}" class="btn btn-outline-light btn-sm me-2">Catálogo</a>
    @auth
        <a href="{{ route('categorias.index') }}" class="btn btn-outline-light btn-sm me-2">Categorías</a>
        <a href="{{ route('productos.index') }}" class="btn btn-outline-light btn-sm me-2">Administrar</a>
        <form method="POST" action="{{ route('logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-light btn-sm">Salir</button>
        </form>
    @else
        <a href="{{ route('login') }}" class="btn btn-light btn-sm">Iniciar sesión</a>
    @endauth
</div>
        </div>
    </nav>

    <main class="container mb-5">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-muted py-3">
        <small>Tienda DXN &copy; {{ date('Y') }}</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>