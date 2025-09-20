<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    //
    public function index()
    {
        return view('auth.register');
    }
    public function store(Request $request)
    {

        // dd($request);
        // Validar y registrar al usuario
        $request->validate([
            'name' => 'required|string|max:30',
            'username' => 'required|string|max:20|min:3|unique:users|alpha_dash',
            'email' => 'required|string|email|max:50|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);

        // Crear el usuario
        $user = User::create([
            'name' => $request->name,
            'username' => Str::slug($request->username),
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Autenticar al usuario
        auth()->attempt($request->only('email', 'password'));
        // Auth::login($user);

        return redirect()->route('posts.index', auth()->user()->username);
    }
}
