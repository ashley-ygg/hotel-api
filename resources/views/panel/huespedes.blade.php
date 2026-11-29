@extends('layouts.panel')

@section('titulo', 'Huéspedes')
@section('subtitulo', 'Consulta, registra, edita y elimina los huéspedes.')

@section('acciones')
    <button class="btn" id="btnNuevo">+ Nuevo huésped</button>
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
    recurso: 'huespedes',
    nuevo: 'Nuevo huésped',
    editar: 'Editar huésped',
    columnas: [
        { titulo: 'ID', valor: (f) => f.id },
        { titulo: 'Nombre', valor: (f) => esc(f.nombre) },
        { titulo: 'Correo', valor: (f) => esc(f.correo) },
        { titulo: 'Teléfono', valor: (f) => esc(f.telefono) },
    ],
    campos: [
        { id: 'nombre', etiqueta: 'Nombre completo', tipo: 'text', maxlength: 100 },
        { id: 'correo', etiqueta: 'Correo electrónico', tipo: 'email', maxlength: 100 },
        { id: 'telefono', etiqueta: 'Teléfono', tipo: 'tel', maxlength: 20 },
    ],
});
</script>
@endpush