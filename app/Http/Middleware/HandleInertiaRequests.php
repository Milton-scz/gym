<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Illuminate\Support\Facades\Auth;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
     public function share(Request $request): array
{
    $sharedData = [
        'flash' => [
            'success' => fn () => $request->session()->get('success'),
            'error'   => fn () => $request->session()->get('error'),
        ],
    ];

    if ($user = $request->user()) {
        // Forzar la carga de la relación
        $user->load('tipoUsuario');
        
        $sharedData['auth'] = [
            'user' => [
                'id' => $user->codigo,
                'name' => $user->name ?: trim($user->nombre . ' ' . $user->apellidoPaterno),
                'email' => $user->email,
                'tipo_usuario' => $user->tipoUsuario->nombre ?? 'Usuario',
                'foto' => $user->foto,
                'profile_photo_url' => $user->profile_photo_url,
                'nombre_completo' => trim($user->nombre . ' ' . $user->apellidoPaterno . ' ' . ($user->apellidoMaterno ?? '')),
            ]
        ];
    }

    return array_merge(parent::share($request), $sharedData);
}
}
