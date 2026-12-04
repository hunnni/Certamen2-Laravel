<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $datos = $request->validate([
            'usuario' => ['required', 'string'],
            'pass' => ['required', 'string'],
        ]);

        if ($datos['usuario'] !== 'userupla' || $datos['pass'] !== 'upla123') {
            return response()->json(['message' => 'Credenciales invalidas'], 401);
        }

        $user = User::updateOrCreate(
            ['email' => 'userupla@local.test'],
            [
                'name' => 'Usuario UPLA',
                'password' => 'upla123',
            ]
        );

        $token = Auth::guard('api')->login($user);

        return $this->respondWithToken($token);
    }

    public function me()
    {
        return response()->json(Auth::guard('api')->user());
    }

    public function logout()
    {
        Auth::guard('api')->logout();

        return response()->json(['message' => 'Sesion cerrada correctamente']);
    }

    public function refresh()
    {
        return $this->respondWithToken(Auth::guard('api')->refresh());
    }

    private function respondWithToken(string $token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60,
        ]);
    }
}
