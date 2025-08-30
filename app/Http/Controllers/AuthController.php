<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Mostrar formulario de login
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Procesar login
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico debe tener un formato válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Redirigir según el rol del usuario
            if (Auth::user()->isAdmin()) {
                return redirect()->intended('/admin')
                    ->with('success', '¡Bienvenida al panel de administración!');
            }

            return redirect()->intended('/dashboard')
                ->with('success', '¡Bienvenida de vuelta!');
        }

        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->withInput($request->except('password'));
    }

    /**
     * Mostrar formulario de registro
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Procesar registro
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre_completo' => 'required|string|max:255',
            'tipo_identificacion' => 'required|in:CC,CE,TI,PP',
            'numero_identificacion' => 'required|string|max:20|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'celular' => 'required|string|max:15',
            'intereses' => 'nullable|array',
            'intereses.*' => 'string|in:Marketing digital,Finanzas,Desarrollo web,Emprendimiento,Desarrollo Personal,Otros',
            'password' => 'required|confirmed|min:3',
        ], [
            'nombre_completo.required' => 'El nombre completo es obligatorio.',
            'tipo_identificacion.required' => 'El tipo de identificación es obligatorio.',
            'tipo_identificacion.in' => 'El tipo de identificación debe ser válido.',
            'numero_identificacion.required' => 'El número de identificación es obligatorio.',
            'numero_identificacion.unique' => 'Este número de identificación ya está registrado.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico debe tener un formato válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'celular.required' => 'El número de celular es obligatorio.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
            'password.min' => 'La contraseña debe tener al menos 3 caracteres.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $user = User::create([
            'name' => $request->nombre_completo,
            'nombre_completo' => $request->nombre_completo,
            'tipo_identificacion' => $request->tipo_identificacion,
            'numero_identificacion' => $request->numero_identificacion,
            'email' => $request->email,
            'celular' => $request->celular,
            'intereses' => $request->intereses ?? [],
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        Auth::login($user);

        // Redirigir según el rol del usuario
        if ($user->isAdmin()) {
            return redirect('/admin')
                ->with('success', '¡Registro exitoso! Bienvenida al panel de administración.');
        }

        return redirect('/dashboard')
            ->with('success', '¡Registro exitoso! Bienvenida a nuestra plataforma de talleres.');
    }

    /**
     * Cerrar sesión
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Has cerrado sesión exitosamente.');
    }

    /**
     * Mostrar perfil de usuario
     */
    public function profile()
    {
        $user = Auth::user();
        $inscripciones = $user->inscripciones()->with('taller')->latest()->get();
        
        return view('auth.profile', compact('user', 'inscripciones'));
    }

    /**
     * Actualizar perfil
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'nombre_completo' => 'required|string|max:255',
            'celular' => 'required|string|max:15',
            'intereses' => 'nullable|array',
            'intereses.*' => 'string|in:Marketing digital,Finanzas,Desarrollo web,Emprendimiento,Desarrollo Personal,Otros',
        ], [
            'nombre_completo.required' => 'El nombre completo es obligatorio.',
            'celular.required' => 'El número de celular es obligatorio.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user->update([
            'name' => $request->nombre_completo,
            'nombre_completo' => $request->nombre_completo,
            'celular' => $request->celular,
            'intereses' => $request->intereses ?? [],
        ]);

        return redirect()->back()
            ->with('success', 'Perfil actualizado exitosamente.');
    }
}
