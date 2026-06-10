<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validamos los datos de entrada de la petición
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // 2. Buscamos el usuario cuyo email clonado/asociado en la tabla 'personas' coincida
        $user = User::whereHas('persona', function ($query) use ($request) {
            $query->where('email', $request->email);
        })->with(['persona', 'role'])->first(); // Traemos las relaciones cargadas

        // 3. Verificamos credenciales
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Credenciales incorrectas'
            ], 401);
        }

        // 4. Verificamos si el usuario está activo
        if (!$user->is_active) {
            return response()->json([
                'message' => 'Usuario inactivo'
            ], 403);
        }

        // 5. Generamos el Token de Sanctum
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout exitoso'
        ]);
    }
}
