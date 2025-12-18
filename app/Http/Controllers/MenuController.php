<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Opcion;
use App\Models\Menu;

class MenuController extends Controller
{
    public function getMenuOptions()
    {
        set_time_limit(60);
        $user = Auth::user();
        $tipoUsuario = $user->tipoUsuario;

        $permisos = $tipoUsuario->permisos;

        $menuOptions = [];

        foreach ($permisos as $permiso) {
            $opcion = Opcion::find($permiso->codOpcionF);
            if ($opcion) {
                $menu = Menu::find($opcion->codMenuF);

                if ($menu) {
                    $menuName = $menu->nombre;
                    $menuIcon = $menu->icono;

                    if (!isset($menuOptions[$menuName])) {
                        $menuOptions[$menuName] = [
                            'name' => $menuName,
                            'icon' => $menuIcon,
                            'options' => [],
                        ];
                    }

                    $menuOptions[$menuName]['options'][] = [
                        'name' => $opcion->nombre,
                        'icon' => $opcion->icono,
                        'route' => $opcion->ruta, 
                    ];
                }
            }
        }


        return response()->json([
            'menuOptions' => array_values($menuOptions),
            'tipoUsuario' => $tipoUsuario->codTipoUsuario,
        ]);
    }
}
