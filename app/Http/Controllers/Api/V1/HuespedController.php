<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Huesped;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;

class HuespedController extends Controller
{
    private function reglas(?int $id = null): array
    {
        return [
            'nombre'   => ['required', 'string', 'max:100'],
            'correo'   => ['required', 'email', 'max:100', Rule::unique('huespedes', 'correo')->ignore($id)],
            'telefono' => ['required', 'string', 'max:20'],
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
            return $this->respuesta(true, 'Lista de huéspedes', Huesped::all(), 200);
        } catch (Throwable $e) {
            return $this->respuesta(false, 'Error interno del servidor', null, 500);
        }
    }


    public function show(string $id): JsonResponse
    {
        $huesped = Huesped::with('reservaciones')->find($id);

        if (!$huesped) {
            return $this->respuesta(false, 'Huésped no encontrado', null, 404);
        }

        return $this->respuesta(true, 'Huésped encontrado', $huesped, 200);
    }


    public function store(Request $request): JsonResponse
    {
        $validador = Validator::make($request->all(), $this->reglas());

        if ($validador->fails()) {
            return $this->respuesta(false, 'Datos inválidos', $validador->errors(), 400);
        }

        try {
            $huesped = Huesped::create($validador->validated());
            return $this->respuesta(true, 'Huésped creado', $huesped, 201);
        } catch (Throwable $e) {
            return $this->respuesta(false, 'Error interno del servidor', null, 500);
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $huesped = Huesped::find($id);

        if (!$huesped) {
            return $this->respuesta(false, 'Huésped no encontrado', null, 404);
        }

        $validador = Validator::make($request->all(), $this->reglas($huesped->id));

        if ($validador->fails()) {
            return $this->respuesta(false, 'Datos inválidos', $validador->errors(), 400);
        }

        try {
            $huesped->update($validador->validated());
            return $this->respuesta(true, 'Huésped actualizado', $huesped, 200);
        } catch (Throwable $e) {
            return $this->respuesta(false, 'Error interno del servidor', null, 500);
        }
    }


    public function destroy(string $id): JsonResponse
    {
        $huesped = Huesped::find($id);

        if (!$huesped) {
            return $this->respuesta(false, 'Huésped no encontrado', null, 404);
        }

        $huesped->delete();

        return $this->respuesta(true, 'Huésped eliminado', null, 200);
    }
}