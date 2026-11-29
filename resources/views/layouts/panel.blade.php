<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') - Panel - {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/hotel.css') }}">
    <link rel="stylesheet" href="{{ asset('css/panel.css') }}">
    <script>
        (function () {
            var token = localStorage.getItem('token');
            var usuario = null;
            try { usuario = JSON.parse(localStorage.getItem('usuario')); } catch (e) {}

            if (!token || !usuario) { location.href = '/login'; }
            else if (usuario.rol !== 'admin') { location.href = '/'; }
        })();
    </script>
</head>
<body class="con-panel">
    <aside class="menu">
        <a class="marca" href="/panel">🏨 {{ config('app.name') }}</a>

        <p class="menu-titulo">General</p>
        <a href="/">Catálogo</a>

        <p class="menu-titulo">Gestión</p>
        <a href="/panel" class="{{ request()->is('panel') ? 'activo' : '' }}">Inicio</a>
        <a href="/panel/habitaciones" class="{{ request()->is('panel/habitaciones') ? 'activo' : '' }}">Habitaciones</a>
         <a href="/panel/huespedes" class="{{ request()->is('panel/huespedes') ? 'activo' : '' }}">Huéspedes</a>
        <a href="/panel/servicios" class="{{ request()->is('panel/servicios') ? 'activo' : '' }}">Servicios</a>
        <a href="/panel/reservaciones" class="{{ request()->is('panel/reservaciones') ? 'activo' : '' }}">Reservaciones</a>
        <button class="salir" onclick="cerrarSesion()">Cerrar sesión</button>
    </aside>

    <section class="contenido">
        <header class="encabezado">
            <div>
                <h1>@yield('titulo')</h1>
                <p>@yield('subtitulo')</p>
            </div>
            @yield('acciones')
        </header>

        @yield('contenido')
    </section>

    <div class="fondo-modal" id="modalForm">
        <div class="modal">
            <h2 id="formTitulo"></h2>
            <form id="formCrud" novalidate>
                <div id="formCampos"></div>
                <p class="error-texto" id="formError"></p>
                <div class="acciones">
                    <button type="button" class="btn secundario" onclick="cerrarModal('modalForm')">Cancelar</button>
                    <button type="submit" class="btn" id="formGuardar">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/hotel.js') }}"></script>
    <script src="{{ asset('js/panel.js') }}"></script>
    @stack('scripts')
</body>
</html>