@extends('layouts.panel')

@section('titulo', 'Servicios')
@section('subtitulo', 'Consulta, registra, edita y elimina los servicios del hotel.')

@section('acciones')
    <button class="btn" id="btnNuevo">+ Nuevo servicio</button>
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
    recurso: 'servicios',
    nuevo: 'Nuevo servicio',
    editar: 'Editar servicio',
    columnas: [
        { titulo: 'ID', valor: (f) => f.id },
        { titulo: 'Nombre', valor: (f) => esc(f.nombre) },
        { titulo: 'Precio', valor: (f) => dinero(f.precio) },
    ],
    campos: [
        { id: 'nombre', etiqueta: 'Nombre', tipo: 'text', maxlength: 50 },
        { id: 'precio', etiqueta: 'Precio', tipo: 'number', min: 0, paso: '0.01' },
    ],
});
</script>
@endpush