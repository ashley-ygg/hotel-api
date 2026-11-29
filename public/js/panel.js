function attr(valor) {
    return esc(valor).replace(/"/g, '&quot;');
}

function iniciarCrud(config) {
    const cabeza = document.getElementById('tablaCabeza');
    const cuerpo = document.getElementById('tablaCuerpo');
    const formulario = document.getElementById('formCrud');
    const camposCaja = document.getElementById('formCampos');
    const errorCaja = document.getElementById('formError');
    const botonGuardar = document.getElementById('formGuardar');
    const totalColumnas = config.columnas.length + 1;

    let filas = [];
    let editandoId = null;

    cabeza.innerHTML = '<tr>' +
        config.columnas.map((c) => `<th>${esc(c.titulo)}</th>`).join('') +
        '<th>Acciones</th></tr>';

    async function cargar() {
        cuerpo.innerHTML = `<tr><td colspan="${totalColumnas}">Cargando…</td></tr>`;
        try {
            const r = await api('/' + config.recurso);
            if (!r.ok) throw new Error(r.message);
            filas = r.data;
            pintar();
        } catch (e) {
            cuerpo.innerHTML = `<tr><td colspan="${totalColumnas}">No se pudieron cargar los datos.</td></tr>`;
        }
    }

    function pintar() {
        if (!filas.length) {
            cuerpo.innerHTML = `<tr><td colspan="${totalColumnas}">Aún no hay registros.</td></tr>`;
            return;
        }

        cuerpo.innerHTML = filas.map((fila) => `
            <tr>
                ${config.columnas.map((c) => `<td>${c.valor(fila)}</td>`).join('')}
                <td>
                    <div class="acciones-fila">
                        <button class="btn-chico" data-accion="editar" data-id="${fila.id}">Editar</button>
                        <button class="btn-chico rojo" data-accion="borrar" data-id="${fila.id}">Eliminar</button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    async function opcionesDe(campo) {
        if (campo.opciones) {
            return campo.opciones.map((o) => (typeof o === 'object' ? o : { valor: o, texto: o }));
        }
        if (campo.opcionesApi) {
            const r = await api(campo.opcionesApi.ruta);
            return r.ok
                ? r.data.map((x) => ({ valor: x[campo.opcionesApi.valor], texto: campo.opcionesApi.texto(x) }))
                : [];
        }
        return [];
    }

    async function abrirFormulario(fila) {
        editandoId = fila ? fila.id : null;
        document.getElementById('formTitulo').textContent = fila ? config.editar : config.nuevo;
        errorCaja.textContent = '';

        let html = '';

        for (const c of config.campos) {
            const valor = fila ? (c.leer ? c.leer(fila) : fila[c.id]) : (c.inicial ?? '');
            const id = 'f_' + c.id;

            if (c.tipo === 'checkbox') {
                html += `<div class="campo"><label class="marca-check"><input type="checkbox" id="${id}" ${valor ? 'checked' : ''}> ${esc(c.etiqueta)}</label></div>`;
            } else if (c.tipo === 'select') {
                const opciones = await opcionesDe(c);
                html += `<div class="campo"><label for="${id}">${esc(c.etiqueta)}</label><select id="${id}">` +
                    opciones.map((o) => `<option value="${attr(o.valor)}" ${String(o.valor) === String(valor) ? 'selected' : ''}>${esc(o.texto)}</option>`).join('') +
                    '</select></div>';
            } else if (c.tipo === 'checks') {
                const opciones = await opcionesDe(c);
                const marcados = Array.isArray(valor) ? valor.map(Number) : [];
                html += `<div class="campo"><label>${esc(c.etiqueta)}</label><div class="checks">` +
                    opciones.map((o) => `<label><input type="checkbox" name="${c.id}" value="${attr(o.valor)}" ${marcados.includes(Number(o.valor)) ? 'checked' : ''}> ${esc(o.texto)}</label>`).join('') +
                    '</div></div>';
            } else {
                html += `<div class="campo"><label for="${id}">${esc(c.etiqueta)}</label>` +
                    `<input type="${c.tipo}" id="${id}" value="${attr(valor)}"` +
                    `${c.maxlength ? ` maxlength="${c.maxlength}"` : ''}` +
                    `${c.min !== undefined ? ` min="${c.min}"` : ''}` +
                    `${c.max !== undefined ? ` max="${c.max}"` : ''}` +
                    `${c.paso ? ` step="${c.paso}"` : ''}></div>`;
            }
        }

        camposCaja.innerHTML = html;
        abrirModal('modalForm');
    }

    formulario.addEventListener('submit', async (e) => {
        e.preventDefault();

        const datos = {};

        for (const c of config.campos) {
            if (c.tipo === 'checkbox') {
                datos[c.id] = document.getElementById('f_' + c.id).checked;
            } else if (c.tipo === 'checks') {
                datos[c.id] = [...camposCaja.querySelectorAll(`input[name="${c.id}"]:checked`)].map((i) => Number(i.value));
            } else {
                const texto = document.getElementById('f_' + c.id).value.trim();
                const esNumero = c.tipo === 'number' || (c.tipo === 'select' && c.opcionesApi);
                datos[c.id] = esNumero && texto !== '' ? Number(texto) : texto;
            }
        }

        const vacios = config.campos.filter((c) => !['checkbox', 'checks'].includes(c.tipo) && datos[c.id] === '');

        if (vacios.length) {
            errorCaja.textContent = 'Completa estos campos: ' + vacios.map((c) => c.etiqueta).join(', ') + '.';
            return;
        }

        errorCaja.textContent = '';
        botonGuardar.disabled = true;

        try {
            const ruta = editandoId ? `/${config.recurso}/${editandoId}` : `/${config.recurso}`;
            const r = await api(ruta, { method: editandoId ? 'PUT' : 'POST', body: JSON.stringify(datos) });

            if (r.ok) {
                cerrarModal('modalForm');
                aviso(r.message);
                cargar();
            } else {
                errorCaja.textContent = r.data && typeof r.data === 'object'
                    ? Object.values(r.data).flat().join(' ')
                    : r.message;
            }
        } catch (err) {
            errorCaja.textContent = 'No se pudo conectar con el servidor.';
        } finally {
            botonGuardar.disabled = false;
        }
    });

    cuerpo.addEventListener('click', async (e) => {
        const boton = e.target.closest('[data-accion]');
        if (!boton) return;

        const id = Number(boton.dataset.id);
        const fila = filas.find((f) => f.id === id);

        if (boton.dataset.accion === 'editar') {
            abrirFormulario(fila);
        }

        if (boton.dataset.accion === 'borrar') {
            if (!confirm('¿Seguro que quieres eliminar este registro?')) return;

            const r = await api(`/${config.recurso}/${id}`, { method: 'DELETE' });
            aviso(r.message, r.ok ? 'ok' : 'error');
            if (r.ok) cargar();
        }
    });

    cuerpo.addEventListener('change', async (e) => {
        const el = e.target.closest('[data-cambio]');
        if (el && config.alCambiar) {
            await config.alCambiar(Number(el.dataset.id), el.value, { filas, aviso, cargar });
        }
    });

    document.getElementById('btnNuevo').addEventListener('click', () => abrirFormulario(null));

    cargar();
}