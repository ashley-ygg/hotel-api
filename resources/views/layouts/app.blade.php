<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') - {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/hotel.css') }}">
</head>
<body>
    <header class="topbar">
        <a class="marca" href="/">🏨 {{ config('app.name') }}</a>
        <nav>
            <a href="/">Habitaciones</a>
            <span id="zonaSesion" class="zona-sesion"></span>
        </nav>
    </header>

    <main>
        @yield('contenido')
    </main>

    <footer class="pie">© {{ date('Y') }} {{ config('app.name') }}</footer>

    <script src="{{ asset('js/hotel.js') }}"></script>
    @stack('scripts')
</body>
</html>