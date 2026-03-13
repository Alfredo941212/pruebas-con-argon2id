<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UsuarioInseguro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthDemoController extends Controller
{
    public function showRegistro()
    {
        return view('auth-demo.registro');
    }

    public function showLoginInseguro()
    {
        return view('auth-demo.login-inseguro');
    }

    public function showLoginSeguro()
    {
        return view('auth-demo.login-seguro');
    }

    public function registroInseguro(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios_inseguros,email',
            'password' => 'required|string|min:4',
        ]);

        UsuarioInseguro::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        return redirect()->route('login.inseguro')
            ->with('success', 'Usuario vulnerable registrado.');
    }

    public function registroSeguro(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login.seguro')
            ->with('success', 'Usuario seguro registrado con Argon2id.');
    }

    public function loginInseguro(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $usuario = UsuarioInseguro::where('email', $request->email)->first();

        if ($usuario && $usuario->password === $request->password) {
            session(['usuario_inseguro' => $usuario->id]);
            return redirect()->route('panel.inseguro');
        }

        return back()->withErrors([
            'email' => 'Credenciales incorrectas en login vulnerable.'
        ])->withInput();
    }

    public function loginSeguro(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->route('panel.seguro');
        }

        return back()->withErrors([
            'email' => 'Credenciales incorrectas en login seguro.'
        ])->withInput();
    }
}