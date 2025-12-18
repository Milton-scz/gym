<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Opcion;

class OpcionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $opciones = [
            // Opciones para Módulo Usuario (codMenuF: 1)
            ['nombre' => 'Gestionar Tipos de Usuario', 'ruta' => 'tipoUsuario.index', 'icono' => 'fas fa-user-tag', 'codMenuF' => 1],
            ['nombre' => 'Gestionar Clientes', 'ruta' => 'cliente.index', 'icono' => 'fas fa-user', 'codMenuF' => 1],
            ['nombre' => 'Gestionar Encargados', 'ruta' => 'encargado.index', 'icono' => 'fas fa-user-tie', 'codMenuF' => 1],
            ['nombre' => 'Gestionar Entrenadores', 'ruta' => 'entrenadores.index', 'icono' => 'fas fa-chalkboard-teacher', 'codMenuF' => 1],
            ['nombre' => 'Backup del Sistema', 'ruta' => 'backup.index', 'icono' => 'fas fa-database', 'codMenuF' => 1],
            
            // Opciones para Módulo Membresía (codMenuF: 2)
            ['nombre' => 'Gestionar Membresías', 'ruta' => 'membresias.index', 'icono' => 'fas fa-id-card', 'codMenuF' => 2],
            ['nombre' => 'Gestionar Servicios', 'ruta' => 'servicio.index', 'icono' => 'fas fa-dumbbell', 'codMenuF' => 2],
            ['nombre' => 'Gestionar Promociones', 'ruta' => 'promocion.index', 'icono' => 'fas fa-percentage', 'codMenuF' => 2],
            
            // Opciones para Módulo Producto (codMenuF: 3)
            ['nombre' => 'Gestionar Compras', 'ruta' => 'compras.index', 'icono' => 'fas fa-shopping-cart', 'codMenuF' => 3],
            ['nombre' => 'Gestionar Ventas', 'ruta' => 'ventas.index', 'icono' => 'fas fa-cash-register', 'codMenuF' => 3],
            ['nombre' => 'Gestionar Productos', 'ruta' => 'producto.index', 'icono' => 'fas fa-box', 'codMenuF' => 3],
            ['nombre' => 'Gestionar Categorías', 'ruta' => 'categoria.index', 'icono' => 'fas fa-tags', 'codMenuF' => 3],
            
            // Opciones para Módulo Reportes (codMenuF: 4)
            ['nombre' => 'Reporte Compras', 'ruta' => 'reportes.compras', 'icono' => 'fas fa-shopping-cart', 'codMenuF' => 4],
            ['nombre' => 'Reporte Ventas', 'ruta' => 'reportes.ventas', 'icono' => 'fas fa-chart-line', 'codMenuF' => 4],
            ['nombre' => 'Reporte Membresías', 'ruta' => 'reportes.membresias', 'icono' => 'fas fa-id-card', 'codMenuF' => 4],
        ];

        foreach ($opciones as $opcion) {
            Opcion::create($opcion);
        }
    }
}