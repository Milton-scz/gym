<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoUsuario;
use App\Models\Permiso;
use App\Models\TipoUsuarioPermiso;

class TipoUsuarioPermisoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipoUsuario = TipoUsuario::find(3);

        if ($tipoUsuario) {
            $permisosVer = Permiso::where('accion', 'ver')->get();

            foreach ($permisosVer as $permiso) {
                TipoUsuarioPermiso::create([
                    'codTipoUsuarioF' => $tipoUsuario->codTipoUsuario,  
                    'codPermisoF' => $permiso->codPermiso,  
                ]);
            }
        }
    }
}