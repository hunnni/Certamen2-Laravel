<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebAuthController extends Controller
{
    public function mostrarLogin()
    {
        $numero1 = random_int(1, 9);
        $numero2 = random_int(1, 9);

        session([
            'captcha_respuesta' => $numero1 + $numero2
        ]);

        return view('auth.login', compact('numero1', 'numero2'));
    }

    public function login(Request $request)
    {
        if (
            (int) $request->input('captcha') !==
            (int) session('captcha_respuesta', -1)
        ) {
            return back()->withErrors([
                'captcha' => 'La respuesta del CAPTCHA es incorrecta.'
            ]);
        }

        $request->session()->forget('captcha_respuesta');

        $datos = $request->validate([
            'usuario' => 'required|string',
            'pass' => 'required|string',
        ]);

        if (
            $datos['usuario'] !== 'userupla' ||
            $datos['pass'] !== 'upla123'
        ) {
            return back()->withErrors([
                'login' => 'Usuario o contraseña incorrectos'
            ]);
        }

        Auth::loginUsingId(1);

        $request->session()->regenerate();

        return redirect('/panel');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
