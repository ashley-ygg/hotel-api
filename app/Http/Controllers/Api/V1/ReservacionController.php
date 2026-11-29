<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Reservacion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;
use App\Models\Habitacion;
use App\Models\Huesped;
use Illuminate\Support\Facades\DB;

class ReservacionController extends Controller
{
    private function reglas(): array
    {
        return [
            'habitacion_id' => ['required', 'integer', 'exists:habitaciones,id'],
            'huesped_id'    => ['required', 'integer', 'exists:huespedes,id'],
            'fecha_entrada' => ['required', 'date'],
            'fecha_salida'  => ['required', 'date', 'after:fecha_entrada'],
            'estatus'       => ['sometimes', Rule::in(['pendiente', 'confirmada', 'cancelada', 'completada'])],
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
            $reservaciones = Reservacion::with(['habitacion', 'huesped'])->get();
            return $this->respuesta(true, 'Lista de reservaciones', $reservaciones, 200);
        } catch (Throwable $e) {
            return $this->respuesta(false, 'Error interno del servidor', null, 500);
        }
    }


    public function show(string $id): JsonResponse
    {
        $reservacion = Reservacion::with(['habitacion', 'huesped'])->find($id);

        if (!$reservacion) {
            return $this->respuesta(false, 'Reservación no encontrada', null, 404);
        }

        return $this->respuesta(true, 'Reservación encontrada', $reservacion, 200);
    }


    public function store(Request $request): JsonResponse
    {
        $validador = Validator::make($request->all(), $this->reglas());

        if ($validador->fails()) {
            return $this->respuesta(false, 'Datos inválidos', $validador->errors(), 400);
        }

        try {
            $reservacion = Reservacion::create($validador->validated());
            $reservacion->load(['habitacion', 'huesped']);
            return $this->respuesta(true, 'Reservación creada', $reservacion, 201);
        } catch (Throwable $e) {
            return $this->respuesta(false, 'Error interno del servidor', null, 500);
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $reservacion = Reservacion::find($id);

        if (!$reservacion) {
            return $this->respuesta(false, 'Reservación no encontrada', null, 404);
        }

        $validador = Validator::make($request->all(), $this->reglas());

        if ($validador->fails()) {
            return $this->respuesta(false, 'Datos inválidos', $validador->errors(), 400);
        }

        try {
            $reservacion->update($validador->validated());
            $reservacion->load(['habitacion', 'huesped']);
            return $this->respuesta(true, 'Reservación actualizada', $reservacion, 200);
        } catch (Throwable $e) {
            return $this->respuesta(false, 'Error interno del servidor', null, 500);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        $reservacion = Reservacion::find($id);

        if (!$reservacion) {
            return $this->respuesta(false, 'Reservación no encontrada', null, 404);
        }

        $reservacion->delete();

        return $this->respuesta(true, 'Reservación eliminada', null, 200);
    }
       
    public function reservar(Request $request): JsonResponse
    {
        $validador = Validator::make($request->all(), [
            'habitacion_id' => ['required', 'integer', 'exists:habitaciones,id'],
            'nombre'        => ['required', 'string', 'max:100'],
            'correo'        => ['required', 'email', 'max:100'],
            'telefono'      => ['required', 'string', 'max:20'],
            'fecha_entrada' => ['required', 'date', 'after_or_equal:today'],
            'fecha_salida'  => ['required', 'date', 'after:fecha_entrada'],
        ]);

        if ($validador->fails()) {
            return $this->respuesta(false, 'Datos inválidos', $validador->errors(), 400);
        }

        $datos = $validador->validated();
        $habitacion = Habitacion::find($datos['habitacion_id']);

        if (!$habitacion->disponible) {
            return $this->respuesta(false, 'La habitación no está disponible', null, 400);
        }

        $ocupada = Reservacion::where('habitacion_id', $habitacion->id)
            ->where('estatus', '!=', 'cancelada')
            ->where('fecha_entrada', '<', $datos['fecha_salida'])
            ->where('fecha_salida', '>', $datos['fecha_entrada'])
            ->exists();

        if ($ocupada) {
            return $this->respuesta(false, 'La habitación ya está reservada en esas fechas', null, 400);
        }

        try {
            $reservacion = DB::transaction(function () use ($datos, $habitacion) {
                $huesped = Huesped::firstOrCreate(
                    ['correo' => $datos['correo']],
                    ['nombre' => $datos['nombre'], 'telefono' => $datos['telefono']]
                );

                return Reservacion::create([
                    'habitacion_id' => $habitacion->id,
                    'huesped_id'    => $huesped->id,
                    'fecha_entrada' => $datos['fecha_entrada'],
                    'fecha_salida'  => $datos['fecha_salida'],
                    'estatus'       => 'pendiente',
                ]);
            });

            $reservacion->load(['habitacion', 'huesped']);
            return $this->respuesta(true, 'Reservación creada', $reservacion, 201);
        } catch (Throwable $e) {
            return $this->respuesta(false, 'Error interno del servidor', null, 500);
        }
    }
}
