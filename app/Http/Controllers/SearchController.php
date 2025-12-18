<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Promocion;
use App\Models\Servicio;
use App\Models\TipoUsuario;
use App\Models\Opcion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        set_time_limit(60);
        
        // Inicializar TODAS las variables al principio
        $opcionesResult = collect();
        $promociones = collect();
        $servicios = collect();
        $productos = collect();
        $categorias = collect();
        $tiposUsuario = collect();
        
        $searchQuery = $request->input('query');
        $user = Auth::user();
        $tipoUsuario = $user->tipoUsuario;

        $permisos = $tipoUsuario->permisos;

        // Búsqueda de opciones permitidas
        $opcionesPermitidas = Opcion::whereIn('codOpcion', $permisos->pluck('codOpcionF')->toArray())
            ->whereRaw('LOWER(nombre) LIKE ?', ['%' . strtolower($searchQuery) . '%'])
            ->get();

        $opcionesResult = $opcionesPermitidas->map(function ($opcion) {
            return [
                'type' => 'opcion',
                'nombre' => $opcion->nombre . ' (Opción)',
                'ruta' => route($opcion->ruta),
                'icono' => 'fas fa-cogs',
            ];
        });

        // Búsqueda de promociones
        if ($tipoUsuario->codTipoUsuario == 3) {
            $promociones = Promocion::whereRaw('LOWER("nombre") LIKE ?', ['%' . strtolower($searchQuery) . '%'])
                ->get()
                ->map(function ($promocion) {
                    return [
                        'type' => 'promocion',
                        'nombre' => $promocion->nombre . ' (Promoción)',
                        'ruta' => route('promocion.index') . '?search=' . urlencode($promocion->nombre),
                        'icono' => 'fas fa-percentage',
                    ];
                });
        }

        // Búsqueda de servicios
        if ($tipoUsuario->codTipoUsuario == 3) {
            $servicios = Servicio::whereRaw('LOWER("nombre") LIKE ?', ['%' . strtolower($searchQuery) . '%'])
                ->get()
                ->map(function ($servicio) {
                    return [
                        'type' => 'servicio',
                        'nombre' => $servicio->nombre . ' (Servicio)',
                        'ruta' => route('servicio.index') . '?search=' . urlencode($servicio->nombre),
                        'icono' => 'fas fa-concierge-bell',
                    ];
                });
        }

        // Búsqueda de productos
        if ($tipoUsuario->codTipoUsuario == 3) {
            $productos = Producto::whereRaw('LOWER("nombre") LIKE ?', ['%' . strtolower($searchQuery) . '%'])
                ->get()
                ->map(function ($producto) {
                    return [
                        'type' => 'producto',
                        'nombre' => $producto->nombre . ' (Producto)',
                        'ruta' => route('producto.index') . '?search=' . urlencode($producto->nombre),
                        'icono' => 'fas fa-box',
                    ];
                });
        }

        // Búsqueda de categorías
        if ($tipoUsuario->codTipoUsuario == 3) {
            $categorias = Categoria::whereRaw('LOWER("nombre") LIKE ?', ['%' . strtolower($searchQuery) . '%'])
                ->get()
                ->map(function ($categoria) {
                    return [
                        'type' => 'categoria',
                        'nombre' => $categoria->nombre . ' (Categoría)',
                        'ruta' => route('categoria.index') . '?search=' . urlencode($categoria->nombre),
                        'icono' => 'fas fa-tags',
                    ];
                });
        }

        // Búsqueda de tipos de usuario
        if ($tipoUsuario->codTipoUsuario == 5) {
            $tiposUsuario = TipoUsuario::whereRaw('LOWER("nombre") LIKE ?', ['%' . strtolower($searchQuery) . '%'])
                ->get()
                ->map(function ($tipoUsuario) {
                    return [
                        'type' => 'tipo_usuario',
                        'nombre' => $tipoUsuario->nombre . ' (Tipo de Usuario)',
                        'ruta' => route('tipoUsuario.index') . '?search=' . urlencode($tipoUsuario->nombre),
                        'icono' => 'fas fa-user-tag',
                    ];
                });
        }

        $results = $opcionesResult
                                 ->merge($promociones)
                                 ->merge($servicios)
                                 ->merge($productos)
                                 ->merge($categorias)
                                 ->merge($tiposUsuario);

        return response()->json($results->values());  
    }
}