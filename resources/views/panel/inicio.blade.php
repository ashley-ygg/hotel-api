@extends('layouts.panel')

@section('titulo', 'Inicio')
@section('subtitulo', 'Resumen general del hotel.')

@section('contenido')
    <div class="tarjetas-resumen" id="resumen"></div>

    <div class="tabla-caja">
        <h3 class="subtitulo-tabla">Próximas reservaciones</h3>
        <table>
            <thead>
                <tr>
                    <th>Habitación</th>
                    <th>Huésped</th>
                    <th>Entrada</th>
                    <th>Salida</th>
                    <th>Estatus</th>
                </tr>
            </thead>
            <tbody id="proximas"></tbody>
        </table>
    </div>
@endsection

@push('scripts')
<script>
const colorEstatus = { pendiente: 'amarillo', confirmada: 'verde', cancelada: 'rojo', completada: 'gris' };

function fechaCorta(valor) {
    return String(valor).slice(0, 10);
}

async function cargarResumen() {
    const [hab, hue, ser, res] = await Promise.all([
        api('/habitaciones'),
        api('/huespedes'),
        api('/servicios'),
        api('/reservaciones'),
    ]);

    if (!hab.ok || !hue.ok || !ser.ok || !res.ok) {
        document.getElementById('resumen').innerHTML = '<p class="vacio">No se pudieron cargar los datos.</p>';
        return;
    }

    const habitaciones = hab.data;
    const reservaciones = res.data;
    const libres = habitaciones.filter((h) => h.disponible).length;
    const pendientes = reservaciones.filter((r) => r.estatus === 'pendiente').length;

    document.getElementById('resumen').innerHTML = `
        <a class="resumen-card" href="/panel/habitaciones">
            <span>Habitaciones</span>
            <strong>${habitaciones.length}</strong>
            <small>${libres} disponibles</small>
        </a>
        <a class="resumen-card" href="/panel/reservaciones">
            <span>Reservaciones</span>
            <strong>${reservaciones.length}</strong>
            <small>${pendientes} pendientes</small>
        </a>
        <a class="resumen-card" href="/panel/huespedes">
            <span>Huéspedes</span>
            <strong>${hue.data.length}</strong>
            <small>registrados</small>
        </a>
        <a class="resumen-card" href="/panel/servicios">
            <span>Servicios</span>
            <strong>${ser.data.length}</strong>
            <small>disponibles</small>
        </a>
    `;

    const d = new Date();
    d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
    const hoy = d.toISOString().slice(0, 10);

    const proximas = reservaciones
        .filter((r) => r.estatus !== 'cancelada' && fechaCorta(r.fecha_salida) >= hoy)
        .sort((a, b) => fechaCorta(a.fecha_entrada).localeCompare(fechaCorta(b.fecha_entrada)))
        .slice(0, 5);

    document.getElementById('proximas').innerHTML = proximas.length
        ? proximas.map((r) => `
            <tr>
                <td>${r.habitacion ? esc(r.habitacion.numero + ' · ' + r.habitacion.tipo) : '—'}</td>
                <td>${r.huesped ? esc(r.huesped.nombre) : '—'}</td>
                <td>${esc(fechaCorta(r.fecha_entrada))}</td>
                <td>${esc(fechaCorta(r.fecha_salida))}</td>
                <td><span class="estado ${colorEstatus[r.estatus] ?? 'gris'}">${esc(r.estatus)}</span></td>
            </tr>
        `).join('')
        : '<tr><td colspan="5">No hay reservaciones próximas.</td></tr>';
}

cargarResumen();
</script>
@endpush