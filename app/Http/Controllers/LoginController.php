<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    //
    public function index()
    {
        return view('auth.login');
    }
    public function store(Request $request)
    {

        // Validar al usuario
        $credentials = $request->validate([
            'email' => 'required|email|max:50',
            'password' => 'required'
        ]);

        // Intentar autenticar
        if (auth()->attempt($credentials, $request->remember)) {
            // Si se autentica, redireccionar al muro
            return redirect()->route('posts.index', ['user' => auth()->user()->username]);
        }

        // Si no se autentica, regresar con error
        return back()->with('mensaje', 'Credenciales incorrectas')->withInput();
    }
}
