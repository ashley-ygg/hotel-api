let habitaciones = [];
let habitacionActual = null;

const rejilla = document.getElementById('rejilla');
const buscar = document.getElementById('buscar');
const filtroTipo = document.getElementById('filtroTipo');
const filtroCapacidad = document.getElementById('filtroCapacidad');
const soloLibres = document.getElementById('soloLibres');

const formReserva = document.getElementById('formReserva');
const entrada = document.getElementById('entrada');
const salida = document.getElementById('salida');

const fotos = { Sencilla: '/img/sencilla.jpg', Doble: '/img/doble.jpg', Suite: '/img/suite.jpg' };

function fotoDe(tipo) {
    return fotos[tipo] ?? fotos.Sencilla;
}

async function cargar() {
    rejilla.innerHTML = '<p class="vacio">Cargando habitaciones…</p>';
    try {
        const r = await api('/habitaciones');
        if (!r.ok) throw new Error(r.message);
        habitaciones = r.data;
        pintar();
    } catch (e) {
        rejilla.innerHTML = '<p class="vacio">No se pudieron cargar las habitaciones.</p>';
    }
}

function filtradas() {
    const texto = buscar.value.trim().toLowerCase();
    return habitaciones.filter((h) =>
        (!texto || h.numero.toLowerCase().includes(texto) || h.tipo.toLowerCase().includes(texto)) &&
        (!filtroTipo.value || h.tipo === filtroTipo.value) &&
        (!filtroCapacidad.value || h.capacidad >= Number(filtroCapacidad.value)) &&
        (!soloLibres.checked || h.disponible)
    );
}

function chips(servicios, max = 99) {
    const lista = servicios ?? [];
    const visibles = lista.slice(0, max).map((s) => `<span class="chip">${esc(s.nombre)}</span>`).join('');
    const resto = lista.length - max;
    return visibles + (resto > 0 ? `<span class="chip mas">+${resto} más</span>` : '');
}

function pintar() {
    const lista = filtradas();

    if (!lista.length) {
        rejilla.innerHTML = '<p class="vacio">No hay habitaciones con esos filtros.</p>';
        return;
    }

    rejilla.innerHTML = lista.map((h, i) => `
        <article class="tarjeta" style="animation-delay: ${i * 60}ms">
            <div class="foto">
                <div class="img" style="background-image: url('${fotoDe(h.tipo)}')"></div>
                <span class="insignia ${h.disponible ? 'libre' : 'ocupada'}">${h.disponible ? 'Disponible' : 'Ocupada'}</span>
                <span class="precio-flotante">${dinero(h.precio_noche)} <small>/ noche</small></span>
            </div>
            <div class="cuerpo">
                <p class="etiqueta">${esc(h.tipo)}</p>
                <h3>Habitación ${esc(h.numero)}</h3>
                <p class="meta">Piso ${h.piso} · hasta ${h.capacidad} ${h.capacidad === 1 ? 'persona' : 'personas'}</p>
                <div class="chips">${chips(h.servicios, 4)}</div>
                <button class="btn" onclick="verDetalle(${h.id})">Ver detalles</button>
            </div>
        </article>
    `).join('');
}

function verDetalle(id) {
    const h = habitaciones.find((x) => x.id === id);
    if (!h) return;

    document.getElementById('detalleContenido').innerHTML = `
        <div class="modal-foto" style="background-image: url('${fotoDe(h.tipo)}')"></div>
        <h2>Habitación ${esc(h.numero)}</h2>
        <div class="datos">
            <div class="dato"><span>Tipo</span>${esc(h.tipo)}</div>
            <div class="dato"><span>Piso</span>${h.piso}</div>
            <div class="dato"><span>Capacidad</span>${h.capacidad}</div>
            <div class="dato"><span>Precio por noche</span>${dinero(h.precio_noche)}</div>
        </div>
        <p class="meta">Servicios incluidos</p>
        <div class="chips">${chips(h.servicios) || '<span class="meta">Sin servicios registrados</span>'}</div>
    `;

    const boton = document.getElementById('btnReservar');
    boton.disabled = false;
    boton.textContent = 'Reservar';
    boton.onclick = () => abrirReserva(h.id);

    abrirModal('modalDetalle');
}

function hoy() {
    const d = new Date();
    d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
    return d.toISOString().slice(0, 10);
}

function abrirReserva(id) {
    habitacionActual = habitaciones.find((x) => x.id === id);
    if (!habitacionActual) return;

    formReserva.reset();

    const u = usuarioActual();
    if (u) {
        document.getElementById('nombre').value = u.nombre;
        document.getElementById('correo').value = u.correo;
    }

    document.getElementById('reservaTitulo').textContent = `Reservar habitación ${habitacionActual.numero}`;
    document.getElementById('errorReserva').textContent = '';
    document.getElementById('resumen').textContent = '';
    entrada.min = hoy();
    salida.min = hoy();

    cerrarModal('modalDetalle');
    abrirModal('modalReserva');
}

function actualizarResumen() {
    const resumen = document.getElementById('resumen');

    if (!habitacionActual || !entrada.value || !salida.value) {
        resumen.textContent = '';
        return;
    }

    const noches = Math.round((new Date(salida.value) - new Date(entrada.value)) / 86400000);

    if (noches < 1) {
        resumen.textContent = 'La salida debe ser después de la entrada.';
        return;
    }

    resumen.textContent = `${noches} ${noches === 1 ? 'noche' : 'noches'} · Total estimado ${dinero(noches * habitacionActual.precio_noche)}`;
}

entrada.addEventListener('change', () => {
    salida.min = entrada.value || hoy();
    actualizarResumen();
});
salida.addEventListener('change', actualizarResumen);

formReserva.addEventListener('submit', async (e) => {
    e.preventDefault();

    const error = document.getElementById('errorReserva');
    const boton = document.getElementById('btnEnviar');

    const datos = {
        habitacion_id: habitacionActual.id,
        nombre: document.getElementById('nombre').value.trim(),
        correo: document.getElementById('correo').value.trim(),
        telefono: document.getElementById('telefono').value.trim(),
        fecha_entrada: entrada.value,
        fecha_salida: salida.value,
    };

    if (!datos.nombre || !datos.correo || !datos.telefono || !datos.fecha_entrada || !datos.fecha_salida) {
        error.textContent = 'Completa todos los campos.';
        return;
    }

    error.textContent = '';
    boton.disabled = true;

    try {
        const r = await api('/reservar', { method: 'POST', body: JSON.stringify(datos) });

        if (r.ok) {
            cerrarModal('modalReserva');
            aviso('¡Reservación creada! Quedó como pendiente.');
            cargar();
        } else {
            error.textContent = r.data && typeof r.data === 'object'
                ? Object.values(r.data).flat().join(' ')
                : r.message;
        }
    } catch (err) {
        error.textContent = 'No se pudo conectar con el servidor.';
    } finally {
        boton.disabled = false;
    }
});

[buscar, filtroTipo, filtroCapacidad, soloLibres].forEach((el) => {
    el.addEventListener('input', pintar);
});

cargar();