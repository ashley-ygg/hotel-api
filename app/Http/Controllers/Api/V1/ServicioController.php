<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Servicio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;

class ServicioController extends Controller
{
    private function reglas(?int $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:50', Rule::unique('servicios', 'nombre')->ignore($id)],
            'precio' => ['required', 'numeric', 'min:0'],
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
            return $this->respuesta(true, 'Lista de servicios', Servicio::all(), 200);
        } catch (Throwable $e) {
            return $this->respuesta(false, 'Error interno del servidor', null, 500);
        }
    }


    public function show(string $id): JsonResponse
    {
        $servicio = Servicio::with('habitaciones')->find($id);

        if (!$servicio) {
            return $this->respuesta(false, 'Servicio no encontrado', null, 404);
        }

        return $this->respuesta(true, 'Servicio encontrado', $servicio, 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validador = Validator::make($request->all(), $this->reglas());

        if ($validador->fails()) {
            return $this->respuesta(false, 'Datos inválidos', $validador->errors(), 400);
        }

        try {
            $servicio = Servicio::create($validador->validated());
            return $this->respuesta(true, 'Servicio creado', $servicio, 201);
        } catch (Throwable $e) {
            return $this->respuesta(false, 'Error interno del servidor', null, 500);
        }
    }


    public function update(Request $request, string $id): JsonResponse
    {
        $servicio = Servicio::find($id);

        if (!$servicio) {
            return $this->respuesta(false, 'Servicio no encontrado', null, 404);
        }

        $validador = Validator::make($request->all(), $this->reglas($servicio->id));

        if ($validador->fails()) {
            return $this->respuesta(false, 'Datos inválidos', $validador->errors(), 400);
        }

        try {
            $servicio->update($validador->validated());
            return $this->respuesta(true, 'Servicio actualizado', $servicio, 200);
        } catch (Throwable $e) {
            return $this->respuesta(false, 'Error interno del servidor', null, 500);
        }
    }

  
    public function destroy(string $id): JsonResponse
    {
        $servicio = Servicio::find($id);

        if (!$servicio) {
            return $this->respuesta(false, 'Servicio no encontrado', null, 404);
        }

        $servicio->habitaciones()->detach();
        $servicio->delete();

        return $this->respuesta(true, 'Servicio eliminado', null, 200);
    }
}