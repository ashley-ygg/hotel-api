<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear cuenta - {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/hotel.css') }}">
</head>
<body>
    <div class="login-caja">
        <div class="login-tarjeta">
            <h1>🏨 {{ config('app.name') }}</h1>
            <p class="sub">Crea tu cuenta para reservar más rápido</p>

            <form id="formRegistro" novalidate>
                <div class="campo">
                    <label for="nombre">Nombre completo</label>
                    <input type="text" id="nombre" maxlength="100" autocomplete="name">
                </div>
                <div class="campo">
                    <label for="correo">Correo electrónico</label>
                    <input type="email" id="correo" maxlength="100" autocomplete="username">
                </div>
                <div class="campo">
                    <label for="password">Contraseña (mínimo 8 caracteres)</label>
                    <input type="password" id="password" autocomplete="new-password">
                </div>
                <div class="campo">
                    <label for="confirmar">Confirmar contraseña</label>
                    <input type="password" id="confirmar" autocomplete="new-password">
                </div>
                <p class="error-texto" id="errorRegistro"></p>
                <button type="submit" class="btn" id="btnRegistro">Crear cuenta</button>
            </form>

            <a class="volver" href="/login">¿Ya tienes cuenta? Inicia sesión</a>
            <a class="volver" href="/">← Volver al catálogo</a>
        </div>
    </div>

    <script src="{{ asset('js/hotel.js') }}"></script>
    <script>
        if (usuarioActual()) location.href = '/';

        document.getElementById('formRegistro').addEventListener('submit', async (e) => {
            e.preventDefault();

            const error = document.getElementById('errorRegistro');
            const boton = document.getElementById('btnRegistro');
            const nombre = document.getElementById('nombre').value.trim();
            const correo = document.getElementById('correo').value.trim();
            const password = document.getElementById('password').value;
            const confirmar = document.getElementById('confirmar').value;

            if (!nombre || !correo || !password || !confirmar) {
                error.textContent = 'Completa todos los campos.';
                return;
            }
            if (password.length < 8) {
                error.textContent = 'La contraseña debe tener al menos 8 caracteres.';
                return;
            }
            if (password !== confirmar) {
                error.textContent = 'Las contraseñas no coinciden.';
                return;
            }

            error.textContent = '';
            boton.disabled = true;

            try {
                const r = await api('/registro', { method: 'POST', body: JSON.stringify({ nombre, correo, password }) });

                if (r.ok) {
                    localStorage.setItem('token', r.data.token);
                    localStorage.setItem('usuario', JSON.stringify(r.data.usuario));
                    location.href = '/';
                } else if (r.data && r.data.correo) {
                    error.textContent = 'Ese correo ya tiene una cuenta o no es válido.';
                } else if (r.data && r.data.password) {
                    error.textContent = 'La contraseña debe tener al menos 8 caracteres.';
                } else {
                    error.textContent = r.message || 'No se pudo crear la cuenta.';
                }
            } catch (err) {
                error.textContent = 'No se pudo conectar con el servidor.';
            } finally {
                boton.disabled = false;
            }
        });
    </script>
</body>
</html>