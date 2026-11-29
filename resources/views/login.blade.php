<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión - {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/hotel.css') }}">
</head>
<body>
    <div class="login-caja">
        <div class="login-tarjeta">
            <h1>🏨 {{ config('app.name') }}</h1>
            <p class="sub">Inicia sesión para continuar</p>

            <form id="formLogin" novalidate>
                <div class="campo">
                    <label for="correo">Correo electrónico</label>
                    <input type="email" id="correo" autocomplete="username">
                </div>
                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" autocomplete="current-password">
                </div>
                <p class="error-texto" id="errorLogin"></p>
                <button type="submit" class="btn" id="btnLogin">Iniciar sesión</button>
            </form>

            <a class="volver" href="/registro">¿No tienes cuenta? Crear cuenta</a>
            <a class="volver" href="/">← Volver al catálogo</a>
        </div>
    </div>

    <script src="{{ asset('js/hotel.js') }}"></script>
    <script>
        function irSegunRol(usuario) {
            location.href = usuario && usuario.rol === 'admin' ? '/panel' : '/';
        }

        const sesion = usuarioActual();
        if (sesion) irSegunRol(sesion);

        document.getElementById('formLogin').addEventListener('submit', async (e) => {
            e.preventDefault();

            const error = document.getElementById('errorLogin');
            const boton = document.getElementById('btnLogin');
            const correo = document.getElementById('correo').value.trim();
            const password = document.getElementById('password').value;

            if (!correo || !password) {
                error.textContent = 'Escribe tu correo y tu contraseña.';
                return;
            }

            error.textContent = '';
            boton.disabled = true;

            try {
                const r = await api('/login', { method: 'POST', body: JSON.stringify({ correo, password }) });

                if (r.ok) {
                    localStorage.setItem('token', r.data.token);
                    localStorage.setItem('usuario', JSON.stringify(r.data.usuario));
                    irSegunRol(r.data.usuario);
                } else {
                    error.textContent = r.status === 401
                        ? 'Correo o contraseña incorrectos.'
                        : 'Revisa que el correo y la contraseña estén bien escritos.';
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