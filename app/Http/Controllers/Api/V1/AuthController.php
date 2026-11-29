<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    private function respuesta(bool $ok, string $mensaje, mixed $data, int $codigo): JsonResponse
    {
        return response()->json([
            'success' => $ok,
            'message' => $mensaje,
            'data'    => $data,
        ], $codigo);
    }

    private function datosUsuario(User $usuario): array
    {
        return [
            'nombre' => $usuario->name,
            'correo' => $usuario->email,
            'rol'    => $usuario->rol,
        ];
    }

    // POST /api/v1/registro -> 201 / 400
    public function registro(Request $request): JsonResponse
    {
        $validador = Validator::make($request->all(), [
            'nombre'   => ['required', 'string', 'max:100'],
            'correo'   => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:100'],
        ]);

        if ($validador->fails()) {
            return $this->respuesta(false, 'Datos inválidos', $validador->errors(), 400);
        }

        $usuario = new User();
        $usuario->name = $request->nombre;
        $usuario->email = $request->correo;
        $usuario->password = $request->password;
        $usuario->rol = 'cliente';
        $usuario->save();

        $token = $usuario->createToken('cliente')->plainTextToken;

        return $this->respuesta(true, 'Cuenta creada', [
            'token'   => $token,
            'usuario' => $this->datosUsuario($usuario),
        ], 201);
    }

    // POST /api/v1/login -> 200 / 400 / 401
    public function login(Request $request): JsonResponse
    {
        $validador = Validator::make($request->all(), [
            'correo'   => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if ($validador->fails()) {
            return $this->respuesta(false, 'Datos inválidos', $validador->errors(), 400);
        }

        $usuario = User::where('email', $request->correo)->first();

        if (!$usuario || !Hash::check($request->password, $usuario->password)) {
            return $this->respuesta(false, 'Correo o contraseña incorrectos', null, 401);
        }

        $token = $usuario->createToken('sesion')->plainTextToken;

        return $this->respuesta(true, 'Sesión iniciada', [
            'token'   => $token,
            'usuario' => $this->datosUsuario($usuario),
        ], 200);
    }

    // POST /api/v1/logout -> 200
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->respuesta(true, 'Sesión cerrada', null, 200);
    }
}