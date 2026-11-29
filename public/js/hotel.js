const API = '/api/v1';

async function api(ruta, opciones = {}) {
    const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
    const token = localStorage.getItem('token');
    if (token) headers['Authorization'] = 'Bearer ' + token;

    const respuesta = await fetch(API + ruta, { ...opciones, headers });
    const json = await respuesta.json();

    const enPanel = location.pathname.startsWith('/panel');
    if (enPanel && respuesta.status === 401) {
        limpiarSesion();
        location.href = '/login';
    }
    if (enPanel && respuesta.status === 403) {
        location.href = '/';
    }

    return { ok: respuesta.ok, status: respuesta.status, ...json };
}

function limpiarSesion() {
    localStorage.removeItem('token');
    localStorage.removeItem('usuario');
}

function usuarioActual() {
    try {
        return localStorage.getItem('token') ? JSON.parse(localStorage.getItem('usuario')) : null;
    } catch (e) {
        return null;
    }
}

async function cerrarSesion() {
    try { await api('/logout', { method: 'POST' }); } catch (e) {}
    limpiarSesion();
    location.href = location.pathname.startsWith('/panel') ? '/login' : '/';
}

function dinero(valor) {
    return Number(valor).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
}

function esc(texto) {
    const div = document.createElement('div');
    div.textContent = texto ?? '';
    return div.innerHTML;
}

function aviso(texto, tipo = 'ok') {
    const caja = document.createElement('div');
    caja.className = 'aviso ' + (tipo === 'error' ? 'error' : '');
    caja.textContent = texto;
    document.body.appendChild(caja);
    setTimeout(() => caja.remove(), 3000);
}

function abrirModal(id) {
    document.getElementById(id).classList.add('abierto');
}

function cerrarModal(id) {
    document.getElementById(id).classList.remove('abierto');
}

document.addEventListener('click', (e) => {
    if (e.target.classList.contains('fondo-modal')) {
        e.target.classList.remove('abierto');
    }
});

function pintarSesion() {
    const zona = document.getElementById('zonaSesion');
    if (!zona) return;

    const u = usuarioActual();

    if (!u) {
        zona.innerHTML = '<a href="/login">Iniciar sesión</a><a href="/registro">Crear cuenta</a>';
        return;
    }

    zona.innerHTML =
        `<span class="saludo">Hola, ${esc(u.nombre)}</span>` +
        (u.rol === 'admin' ? '<a href="/panel">Panel de gestión</a>' : '') +
        '<button type="button" onclick="cerrarSesion()">Cerrar sesión</button>';
}

pintarSesion();