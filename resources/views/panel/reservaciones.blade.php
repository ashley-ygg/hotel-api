@extends('layouts.panel')

@section('titulo', 'Reservaciones')
@section('subtitulo', 'Revisa las reservaciones y actualiza su estatus.')

@section('acciones')
    <button class="btn" id="btnNuevo">+ Nueva reservación</button>
@endsection

@section('contenido')
    <div class="tabla-caja">
        <table>
            <thead id="tablaCabeza"></thead>
            <tbody id="tablaCuerpo"></tbody>
        </table>
    </div>
@endsection

@push('scripts')
<script>
const estatusLista = ['pendiente', 'confirmada', 'cancelada', 'completada'];

iniciarCrud({
    recurso: 'reservaciones',
    nuevo: 'Nueva reservación',
    editar: 'Editar reservación',
    columnas: [
        { titulo: 'ID', valor: (f) => f.id },
        { titulo: 'Habitación', valor: (f) => f.habitacion ? esc(f.habitacion.numero + ' · ' + f.habitacion.tipo) : '—' },
        { titulo: 'Huésped', valor: (f) => f.huesped ? esc(f.huesped.nombre) : '—' },
        { titulo: 'Entrada', valor: (f) => esc(String(f.fecha_entrada).slice(0, 10)) },
        { titulo: 'Salida', valor: (f) => esc(String(f.fecha_salida).slice(0, 10)) },
        { titulo: 'Noches', valor: (f) => Math.round((new Date(f.fecha_salida) - new Date(f.fecha_entrada)) / 86400000) },
        { titulo: 'Estatus', valor: (f) => `
            <select class="estatus-select" data-cambio data-id="${f.id}">
                ${estatusLista.map((e) => `<option value="${e}" ${f.estatus === e ? 'selected' : ''}>${e}</option>`).join('')}
            </select>` },
    ],
    campos: [
        { id: 'habitacion_id', etiqueta: 'Habitación', tipo: 'select',
          opcionesApi: { ruta: '/habitaciones', valor: 'id', texto: (h) => 'Hab. ' + h.numero + ' · ' + h.tipo } },
        { id: 'huesped_id', etiqueta: 'Huésped', tipo: 'select',
          opcionesApi: { ruta: '/huespedes', valor: 'id', texto: (h) => h.nombre } },
        { id: 'fecha_entrada', etiqueta: 'Fecha de entrada', tipo: 'date', leer: (f) => String(f.fecha_entrada).slice(0, 10) },
        { id: 'fecha_salida', etiqueta: 'Fecha de salida', tipo: 'date', leer: (f) => String(f.fecha_salida).slice(0, 10) },
        { id: 'estatus', etiqueta: 'Estatus', tipo: 'select', opciones: estatusLista, inicial: 'pendiente' },
    ],
    alCambiar: async (id, estatus, ctx) => {
        const f = ctx.filas.find((x) => x.id === id);
        if (!f) return;

        const r = await api('/reservaciones/' + id, {
            method: 'PUT',
            body: JSON.stringify({
                habitacion_id: f.habitacion_id,
                huesped_id: f.huesped_id,
                fecha_entrada: String(f.fecha_entrada).slice(0, 10),
                fecha_salida: String(f.fecha_salida).slice(0, 10),
                estatus: estatus,
            }),
        });

        ctx.aviso(r.ok ? 'Estatus actualizado' : (r.message || 'No se pudo actualizar'), r.ok ? 'ok' : 'error');
        ctx.cargar();
    },
});
</script>
@endpush