<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;
use Inertia\Inertia;

class PerfilController extends Controller
{
public function edit()
{
    $usuario = Auth::user();
    
    $usuario->load('tipoUsuario');
    
    $currentUrl = url()->current();
    $editProfileUrl = route('perfil.edit');
    
    if (!str_contains(url()->previous(), $editProfileUrl)) {
        session(['profile_redirect_url' => url()->previous()]);
    }
    
    return Inertia::render('Perfil/edit', [
        'usuario' => [
            'codigo' => $usuario->codigo,
            'nombre' => $usuario->nombre,
            'apellidoPaterno' => $usuario->apellidoPaterno,
            'apellidoMaterno' => $usuario->apellidoMaterno,
            'carnetIdentidad' => $usuario->carnetIdentidad,
            'celular' => $usuario->celular,
            'activo' => $usuario->activo,
            'especialidad' => $usuario->especialidad,
            'name' => $usuario->name,
            'email' => $usuario->email,
            'profile_photo_url' => $usuario->profile_photo_url,
            'tipo_usuario' => $usuario->tipoUsuario->nombre ?? 'Sin tipo'
        ]
    ]);
}

public function update(Request $request)
{
    $usuario = Auth::user();
    
    $request->validate([
        'name' => [
            'required',
            'string',
            'max:30',
            'unique:users,name,' . $usuario->codigo . ',codigo'
        ],
        'celular' => 'required|numeric|digits_between:7,8',
        'email' => [
            'required',
            'string',
            'email',
            'max:255',
            'unique:users,email,' . $usuario->codigo . ',codigo'
        ],
        'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
    ]);

    $datosActualizar = [
        'name' => $request->name,
        'celular' => $request->celular,
        'email' => $request->email,
    ];

    if ($request->filled('password')) {
        $datosActualizar['password'] = Hash::make($request->password);
    }
    
    if ($request->hasFile('foto')) {
        if ($usuario->profile_photo_path && Storage::disk('public')->exists($usuario->profile_photo_path)) {
            Storage::disk('public')->delete($usuario->profile_photo_path);
        }
        
        $path = $request->file('foto')->store('profile-photos', 'public');
        $datosActualizar['profile_photo_path'] = $path;
    }

    $usuario->update($datosActualizar);

    $redirectUrl = session('profile_redirect_url');
    
    session()->forget('profile_redirect_url');
    
    if ($redirectUrl && !str_contains($redirectUrl, route('perfil.edit'))) {
        return redirect()->to($redirectUrl)
            ->with('success', 'Perfil actualizado exitosamente.');
    }
    
    $previousUrl = url()->previous();
    $editProfileUrl = route('perfil.edit');
    
    if (str_contains($previousUrl, $editProfileUrl)) {
        $twoStepsBack = session('profile_original_referrer', route('encargado'));
        return redirect()->to($twoStepsBack)
            ->with('success', 'Perfil actualizado exitosamente.');
    }
    
    return redirect()->back()
        ->with('success', 'Perfil actualizado exitosamente.');
}
}