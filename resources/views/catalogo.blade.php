@extends('layouts.app')

@section('titulo', 'Habitaciones')

@section('contenido')
<section class="hero">
    <h1>Encuentra tu habitación ideal</h1>
    <p>Consulta disponibilidad, precios y servicios de cada habitación.</p>
</section>

<div class="contenedor">
    <div class="filtros">
        <input type="search" id="buscar" placeholder="Buscar por número o tipo…">
        <select id="filtroTipo">
            <option value="">Todos los tipos</option>
            <option>Sencilla</option>
            <option>Doble</option>
            <option>Suite</option>
        </select>
        <select id="filtroCapacidad">
            <option value="">Cualquier capacidad</option>
            <option value="1">1 persona o más</option>
            <option value="2">2 personas o más</option>
            <option value="4">4 personas o más</option>
        </select>
        <label><input type="checkbox" id="soloLibres"> Solo disponibles</label>
    </div>

    <div class="rejilla" id="rejilla"></div>
</div>

<div class="fondo-modal" id="modalDetalle">
    <div class="modal">
        <div id="detalleContenido"></div>
        <div class="acciones">
            <button class="btn secundario" onclick="cerrarModal('modalDetalle')">Cerrar</button>
            <button class="btn" id="btnReservar">Reservar</button>
        </div>
    </div>
</div>

<div class="fondo-modal" id="modalReserva">
    <div class="modal">
        <h2 id="reservaTitulo">Reservar habitación</h2>
        <form id="formReserva" novalidate>
            <div class="campo">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" maxlength="100">
            </div>
            <div class="campo">
                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" maxlength="100">
            </div>
            <div class="campo">
                <label for="telefono">Teléfono</label>
                <input type="tel" id="telefono" maxlength="20" placeholder="Ej. 8711234567">
            </div>
            <div class="dos-columnas">
                <div class="campo">
                    <label for="entrada">Entrada</label>
                    <input type="date" id="entrada">
                </div>
                <div class="campo">
                    <label for="salida">Salida</label>
                    <input type="date" id="salida">
                </div>
            </div>
            <p class="resumen" id="resumen"></p>
            <p class="error-texto" id="errorReserva"></p>
            <div class="acciones">
                <button type="button" class="btn secundario" onclick="cerrarModal('modalReserva')">Cancelar</button>
                <button type="submit" class="btn" id="btnEnviar">Confirmar reservación</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/catalogo.js') }}"></script>
@endpush