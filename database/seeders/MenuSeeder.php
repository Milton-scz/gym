<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'nombre' => 'Módulo Usuario',
                'icono' => 'fas fa-users-cog',
            ],
            [
                'nombre' => 'Módulo Membresía',
                'icono' => 'fas fa-id-card',
            ],
            [
                'nombre' => 'Módulo Producto',
                'icono' => 'fas fa-box',
            ],
            [
                'nombre' => 'Módulo Reportes',
                'icono' => 'fas fa-chart-bar',
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu); 
        }
    }
}