<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Habitacion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;

class HabitacionController extends Controller
{
    private function reglas(?int $id = null): array
    {
        return [
            'numero'       => ['required', 'string', 'max:10', Rule::unique('habitaciones', 'numero')->ignore($id)],
            'tipo'         => ['required', 'string', 'max:30'],
            'capacidad'    => ['required', 'integer', 'min:1', 'max:20'],
            'precio_noche' => ['required', 'numeric', 'min:0'],
            'piso'         => ['required', 'integer', 'min:0', 'max:100'],
            'disponible'   => ['sometimes', 'boolean'],
            'servicios'    => ['sometimes', 'array'],
            'servicios.*'  => ['integer', 'exists:servicios,id'],
        ];
    }

    private function respuesta(bool $ok, string $mensaje, mixed $data, int $codigo): JsonResponse
    {
        return response()->json([
            'success' => $ok,
            'message' => $mensaje,
            'data'    => $data,
        ], $codigo);
    }

  
    public function index(): JsonResponse
    {
        try {
            $habitaciones = Habitacion::with('servicios')->get();
            return $this->respuesta(true, 'Lista de habitaciones', $habitaciones, 200);
        } catch (Throwable $e) {
            return $this->respuesta(false, 'Error interno del servidor', null, 500);
        }
    }


    public function show(string $id): JsonResponse
    {
        $habitacion = Habitacion::with('servicios')->find($id);

        if (!$habitacion) {
            return $this->respuesta(false, 'Habitación no encontrada', null, 404);
        }

        return $this->respuesta(true, 'Habitación encontrada', $habitacion, 200);
    }


    public function store(Request $request): JsonResponse
    {
        $validador = Validator::make($request->all(), $this->reglas());

        if ($validador->fails()) {
            return $this->respuesta(false, 'Datos inválidos', $validador->errors(), 400);
        }

        $datos = $validador->validated();
        $servicios = $datos['servicios'] ?? [];
        unset($datos['servicios']);

        try {
            $habitacion = Habitacion::create($datos);
            $habitacion->servicios()->sync($servicios);
            $habitacion->load('servicios');
            return $this->respuesta(true, 'Habitación creada', $habitacion, 201);
        } catch (Throwable $e) {
            return $this->respuesta(false, 'Error interno del servidor', null, 500);
        }
    }

  
    public function update(Request $request, string $id): JsonResponse
    {
        $habitacion = Habitacion::find($id);

        if (!$habitacion) {
            return $this->respuesta(false, 'Habitación no encontrada', null, 404);
        }

        $validador = Validator::make($request->all(), $this->reglas($habitacion->id));

        if ($validador->fails()) {
            return $this->respuesta(false, 'Datos inválidos', $validador->errors(), 400);
        }

        $datos = $validador->validated();
        $servicios = $datos['servicios'] ?? null;
        unset($datos['servicios']);

        try {
            $habitacion->update($datos);

            if ($servicios !== null) {
                $habitacion->servicios()->sync($servicios);
            }

            $habitacion->load('servicios');
            return $this->respuesta(true, 'Habitación actualizada', $habitacion, 200);
        } catch (Throwable $e) {
            return $this->respuesta(false, 'Error interno del servidor', null, 500);
        }
    }


    public function destroy(string $id): JsonResponse
    {
        $habitacion = Habitacion::find($id);

        if (!$habitacion) {
            return $this->respuesta(false, 'Habitación no encontrada', null, 404);
        }

        try {
            $habitacion->servicios()->detach();
            $habitacion->delete();
            return $this->respuesta(true, 'Habitación eliminada', null, 200);
        } catch (Throwable $e) {
            return $this->respuesta(false, 'Error interno del servidor', null, 500);
        }
    }
}