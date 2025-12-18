<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'carnet_identidad' => [
                    'required', 
                    'string', 
                    'max:10', 
                    'unique:users,carnet_identidad',
                    'regex:/^[0-9]{7,10}$/'
                ],
                'nombre' => [
                    'required', 
                    'string', 
                    'max:50',
                    'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/'
                ],
                'apellido_paterno' => [
                    'required', 
                    'string', 
                    'max:50',
                    'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/'
                ],
                'apellido_materno' => [
                    'required', 
                    'string', 
                    'max:50',
                    'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/'
                ],
                'celular' => [
                    'required', 
                    'string', 
                    'max:8',
                    'unique:users,celular',
                    'regex:/^[0-9]{8}$/'
                ],
                'nombre_usuario' => [
                    'required', 
                    'string', 
                    'max:20', 
                    'unique:users,nombre_usuario',
                    'regex:/^[a-zA-Z0-9_]+$/'
                ],
                'email' => [
                    'required', 
                    'string', 
                    'lowercase', 
                    'email', 
                    'max:255', 
                    'unique:users,email'
                ],
                'password' => [
                    'required', 
                    'confirmed', 
                    Rules\Password::defaults()
                ],
                'terms' => ['required', 'accepted'],
            ], [
                // Mensajes de error personalizados
                'carnet_identidad.required' => 'El carnet de identidad es obligatorio.',
                'carnet_identidad.unique' => 'Este carnet de identidad ya está registrado.',
                'carnet_identidad.regex' => 'El carnet debe contener entre 7 y 10 dígitos numéricos.',
                
                'nombre.required' => 'El nombre es obligatorio.',
                'nombre.regex' => 'El nombre solo puede contener letras y espacios.',
                
                'apellido_paterno.required' => 'El apellido paterno es obligatorio.',
                'apellido_paterno.regex' => 'El apellido paterno solo puede contener letras y espacios.',
                
                'apellido_materno.required' => 'El apellido materno es obligatorio.',
                'apellido_materno.regex' => 'El apellido materno solo puede contener letras y espacios.',
                
                'celular.required' => 'El celular es obligatorio.',
                'celular.unique' => 'Este número de celular ya está registrado.',
                'celular.regex' => 'El celular debe contener exactamente 8 dígitos numéricos.',
                
                'nombre_usuario.required' => 'El nombre de usuario es obligatorio.',
                'nombre_usuario.unique' => 'Este nombre de usuario ya está en uso.',
                'nombre_usuario.regex' => 'El nombre de usuario solo puede contener letras, números y guiones bajos.',
                
                'email.required' => 'El correo electrónico es obligatorio.',
                'email.unique' => 'Este correo electrónico ya está registrado.',
                'email.email' => 'El formato del correo electrónico no es válido.',
                
                'password.required' => 'La contraseña es obligatoria.',
                'password.confirmed' => 'Las contraseñas no coinciden.',
                'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
                
                'terms.required' => 'Debes aceptar los términos y condiciones.',
                'terms.accepted' => 'Debes aceptar los términos y condiciones.',
            ]);

            // Crear el usuario
            $user = User::create([
                'carnet_identidad' => $validated['carnet_identidad'],
                'nombre' => $validated['nombre'],
                'apellido_paterno' => $validated['apellido_paterno'],
                'apellido_materno' => $validated['apellido_materno'],
                'celular' => $validated['celular'],
                'nombre_usuario' => $validated['nombre_usuario'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'estado' => 'activo', // Estado por defecto
                'rol' => 'usuario', // Rol por defecto
            ]);

            // Disparar evento de registro
            event(new Registered($user));

            // Iniciar sesión automáticamente
            Auth::login($user);

            // Redirigir a la ruta deseada con mensaje de éxito
            return redirect()->route('dashboard')
                ->with('success', '¡Cuenta creada exitosamente! Bienvenido/a ' . $user->nombre);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Retornar errores de validación (Inertia manejará esto automáticamente)
            throw $e;
        } catch (\Exception $e) {
            // Redirigir de vuelta con error
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al crear la cuenta. Por favor, intenta nuevamente.');
        }
    }

    /**
     * Verificar disponibilidad de carnet de identidad
     */
    public function checkCarnet(Request $request)
    {
        $request->validate([
            'carnet_identidad' => 'required|string'
        ]);

        $exists = User::where('carnet_identidad', $request->carnet_identidad)->exists();

        return response()->json([
            'available' => !$exists,
            'message' => $exists ? 'Carnet ya registrado' : 'Carnet disponible'
        ]);
    }

    public function checkUsername(Request $request)
    {
        $request->validate([
            'nombre_usuario' => 'required|string'
        ]);

        $exists = User::where('nombre_usuario', $request->nombre_usuario)->exists();

        return response()->json([
            'available' => !$exists,
            'message' => $exists ? 'Usuario no disponible' : 'Usuario disponible'
        ]);
    }

    /**
     * Verificar disponibilidad de email
     */
    public function checkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $exists = User::where('email', $request->email)->exists();

        return response()->json([
            'available' => !$exists,
            'message' => $exists ? 'Email ya registrado' : 'Email disponible'
        ]);
    }

    /**
     * Verificar disponibilidad de celular
     */
    public function checkCelular(Request $request)
    {
        $request->validate([
            'celular' => 'required|string'
        ]);

        $exists = User::where('celular', $request->celular)->exists();

        return response()->json([
            'available' => !$exists,
            'message' => $exists ? 'Celular ya registrado' : 'Celular disponible'
        ]);
    }
}