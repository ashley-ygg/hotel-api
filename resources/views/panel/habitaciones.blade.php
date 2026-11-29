@extends('layouts.panel')

@section('titulo', 'Habitaciones')
@section('subtitulo', 'Consulta, registra, edita y elimina las habitaciones del hotel.')

@section('acciones')
    <button class="btn" id="btnNuevo">+ Nueva habitación</button>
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
iniciarCrud({
    recurso: 'habitaciones',
    nuevo: 'Nueva habitación',
    editar: 'Editar habitación',
    columnas: [
        { titulo: 'ID', valor: (f) => f.id },
        { titulo: 'Número', valor: (f) => esc(f.numero) },
        { titulo: 'Tipo', valor: (f) => esc(f.tipo) },
        { titulo: 'Capacidad', valor: (f) => f.capacidad },
        { titulo: 'Piso', valor: (f) => f.piso },
        { titulo: 'Precio/noche', valor: (f) => dinero(f.precio_noche) },
        { titulo: 'Servicios', valor: (f) => (f.servicios ?? []).map((s) => esc(s.nombre)).join(', ') || '—' },
        { titulo: 'Estado', valor: (f) => f.disponible
            ? '<span class="estado verde">Disponible</span>'
            : '<span class="estado rojo">Ocupada</span>' },
    ],
    campos: [
        { id: 'numero', etiqueta: 'Número', tipo: 'text', maxlength: 10 },
        { id: 'tipo', etiqueta: 'Tipo', tipo: 'select', opciones: ['Sencilla', 'Doble', 'Suite'] },
        { id: 'capacidad', etiqueta: 'Capacidad (personas)', tipo: 'number', min: 1, max: 20 },
        { id: 'precio_noche', etiqueta: 'Precio por noche', tipo: 'number', min: 0, paso: '0.01' },
        { id: 'piso', etiqueta: 'Piso', tipo: 'number', min: 0, max: 100 },
        { id: 'disponible', etiqueta: 'Disponible', tipo: 'checkbox', inicial: true },
        { id: 'servicios', etiqueta: 'Servicios', tipo: 'checks',
          opcionesApi: { ruta: '/servicios', valor: 'id', texto: (s) => s.nombre },
          leer: (f) => (f.servicios ?? []).map((s) => s.id) },
    ],
});
</script>
@endpush