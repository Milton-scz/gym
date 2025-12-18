<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\Producto;
use App\Models\User;
use App\Models\Pago;
use App\Models\Compra;
use Carbon\Carbon;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function encargado()
    {
        try {
            // Obtener estadísticas en tiempo real
            $estadisticas = $this->obtenerEstadisticas();
            
            return inertia('Encargado', [
                'estadisticas' => $estadisticas
            ]);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al cargar el dashboard: ' . $e->getMessage());
        }
    }

    private function obtenerEstadisticas()
    {
        $hoy = Carbon::today();
        $inicioMes = Carbon::now()->startOfMonth();
        $finMes = Carbon::now()->endOfMonth();
        
        // Ventas de hoy
        $ventasHoy = Venta::whereDate('fechaVenta', $hoy)->count();
        
        // Ventas del mes actual
        $ventasMes = Venta::whereBetween('fechaVenta', [$inicioMes, $finMes])->count();
        
        // Ingresos del mes actual
        $ingresosMes = Venta::whereBetween('fechaVenta', [$inicioMes, $finMes])
            ->with('pago')
            ->get()
            ->sum(function($venta) {
                return $venta->pago ? $venta->pago->monto : 0;
            });
        
        // Clientes activos (usuarios que no son administradores/encargados)
        // Asumiendo que tipoUsuario 1 = Administrador, 2 = Encargado, 3 = Cliente
        $clientesActivos = User::where('codTipoUsuarioF', 3)
            ->where('activo', true)
            ->count();
        
        // Productos en stock
        $productosStock = Producto::where('stock', '>', 0)->count();
        
        // Productos con bajo stock (menos de 10 unidades)
        $productosBajoStock = Producto::where('stock', '<', 10)
            ->where('stock', '>', 0)
            ->count();
        
        // Próximas clases (aquí necesitarías ajustar según tu modelo de clases)
        // Por ahora asumimos que hay un modelo Clase con fecha programada
        $proximasClases = 0; // Clase::where('fechaClase', '>=', $hoy)->count();
        
        // Tendencias y métricas adicionales
        $mesAnteriorInicio = Carbon::now()->subMonth()->startOfMonth();
        $mesAnteriorFin = Carbon::now()->subMonth()->endOfMonth();
        
        // Ventas del mes anterior para comparación
        $ventasMesAnterior = Venta::whereBetween('fechaVenta', [$mesAnteriorInicio, $mesAnteriorFin])->count();
        
        // Ingresos del mes anterior
        $ingresosMesAnterior = Venta::whereBetween('fechaVenta', [$mesAnteriorInicio, $mesAnteriorFin])
            ->with('pago')
            ->get()
            ->sum(function($venta) {
                return $venta->pago ? $venta->pago->monto : 0;
            });
        
        // Calcular porcentajes de crecimiento
        $crecimientoVentas = $ventasMesAnterior > 0 ? 
            (($ventasMes - $ventasMesAnterior) / $ventasMesAnterior) * 100 : 0;
            
        $crecimientoIngresos = $ingresosMesAnterior > 0 ? 
            (($ingresosMes - $ingresosMesAnterior) / $ingresosMesAnterior) * 100 : 0;
        
        // Ticket promedio
        $ticketPromedio = $ventasMes > 0 ? $ingresosMes / $ventasMes : 0;
        
        // Productos más vendidos (top 5)
        $productosMasVendidos = $this->obtenerProductosMasVendidos();
        
        // Actividad reciente (últimas 5 ventas)
        $actividadReciente = Venta::with(['pago', 'usuariosInvolucrados'])
            ->orderBy('fechaVenta', 'desc')
            ->take(5)
            ->get()
            ->map(function($venta) {
                return [
                    'tipo' => 'venta',
                    'descripcion' => 'Venta registrada',
                    'monto' => $venta->pago ? $venta->pago->monto : 0,
                    'fecha' => $venta->fechaVenta->format('d/m/Y H:i'),
                    'usuario' => $venta->usuariosInvolucrados->first()?->nombre ?? 'N/A'
                ];
            });

        return [
            // Estadísticas principales
            'ventasHoy' => $ventasHoy,
            'ventasMes' => $ventasMes,
            'ingresosMes' => $ingresosMes,
            'clientesActivos' => $clientesActivos,
            'productosStock' => $productosStock,
            'productosBajoStock' => $productosBajoStock,
            'proximasClases' => $proximasClases,
            
            // Métricas de crecimiento
            'crecimientoVentas' => round($crecimientoVentas, 1),
            'crecimientoIngresos' => round($crecimientoIngresos, 1),
            
            // Métricas adicionales
            'ticketPromedio' => round($ticketPromedio, 2),
            'ventasMesAnterior' => $ventasMesAnterior,
            'ingresosMesAnterior' => $ingresosMesAnterior,
            
            // Datos para gráficos y listas
            'productosMasVendidos' => $productosMasVendidos,
            'actividadReciente' => $actividadReciente,
            
            // Alertas del sistema
            'alertas' => $this->obtenerAlertas($productosBajoStock)
        ];
    }

    private function obtenerProductosMasVendidos()
    {
        return Producto::withCount(['detallesVenta as total_vendido' => function($query) {
                $query->select(\DB::raw('COALESCE(SUM(cantidad), 0)'));
            }])
            ->orderBy('total_vendido', 'desc')
            ->take(5)
            ->get()
            ->map(function($producto) {
                return [
                    'nombre' => $producto->nombre,
                    'vendidos' => $producto->total_vendido,
                    'stock' => $producto->stock
                ];
            });
    }

    private function obtenerAlertas($productosBajoStock)
    {
        $alertas = [];
        
        // Alerta por productos con bajo stock
        if ($productosBajoStock > 0) {
            $alertas[] = [
                'tipo' => 'inventario',
                'titulo' => 'Productos con stock bajo',
                'descripcion' => "{$productosBajoStock} productos tienen stock bajo",
                'prioridad' => 'alta',
                'accion' => 'revisar_inventario'
            ];
        }
        
        // Verificar si hay ventas hoy (si no hay, podría ser una alerta)
        $ventasHoy = Venta::whereDate('fechaVenta', Carbon::today())->count();
        if ($ventasHoy === 0 && Carbon::now()->hour >= 12) {
            $alertas[] = [
                'tipo' => 'ventas',
                'titulo' => 'Sin ventas hoy',
                'descripcion' => 'No se han registrado ventas hoy',
                'prioridad' => 'media',
                'accion' => 'revisar_ventas'
            ];
        }
        
        return $alertas;
    }

    // Método adicional para obtener datos para gráficos
    public function datosGraficos(Request $request)
    {
        try {
            $rango = $request->get('rango', 'mes'); // mes, semana, año
            
            $datos = match($rango) {
                'semana' => $this->obtenerDatosSemana(),
                'año' => $this->obtenerDatosAnio(),
                default => $this->obtenerDatosMes()
            };
            
            return response()->json($datos);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al obtener datos: ' . $e->getMessage()
            ], 500);
        }
    }

    private function obtenerDatosMes()
    {
        $datos = [];
        $mesActual = Carbon::now();
        
        for ($i = 0; $i < 12; $i++) {
            $mes = $mesActual->copy()->subMonths($i);
            $inicioMes = $mes->copy()->startOfMonth();
            $finMes = $mes->copy()->endOfMonth();
            
            $ventas = Venta::whereBetween('fechaVenta', [$inicioMes, $finMes])->count();
            $ingresos = Venta::whereBetween('fechaVenta', [$inicioMes, $finMes])
                ->with('pago')
                ->get()
                ->sum(function($venta) {
                    return $venta->pago ? $venta->pago->monto : 0;
                });
            
            $datos[] = [
                'periodo' => $mes->format('M Y'),
                'ventas' => $ventas,
                'ingresos' => $ingresos
            ];
        }
        
        return array_reverse($datos);
    }

    private function obtenerDatosSemana()
    {
        $datos = [];
        $hoy = Carbon::today();
        
        for ($i = 0; $i < 7; $i++) {
            $fecha = $hoy->copy()->subDays($i);
            
            $ventas = Venta::whereDate('fechaVenta', $fecha)->count();
            $ingresos = Venta::whereDate('fechaVenta', $fecha)
                ->with('pago')
                ->get()
                ->sum(function($venta) {
                    return $venta->pago ? $venta->pago->monto : 0;
                });
            
            $datos[] = [
                'periodo' => $fecha->format('d/m'),
                'ventas' => $ventas,
                'ingresos' => $ingresos
            ];
        }
        
        return array_reverse($datos);
    }

    private function obtenerDatosAnio()
    {
        $datos = [];
        $anioActual = Carbon::now()->year;
        
        for ($i = 0; $i < 5; $i++) {
            $anio = $anioActual - $i;
            $inicioAnio = Carbon::create($anio, 1, 1);
            $finAnio = Carbon::create($anio, 12, 31);
            
            $ventas = Venta::whereBetween('fechaVenta', [$inicioAnio, $finAnio])->count();
            $ingresos = Venta::whereBetween('fechaVenta', [$inicioAnio, $finAnio])
                ->with('pago')
                ->get()
                ->sum(function($venta) {
                    return $venta->pago ? $venta->pago->monto : 0;
                });
            
            $datos[] = [
                'periodo' => $anio,
                'ventas' => $ventas,
                'ingresos' => $ingresos
            ];
        }
        
        return array_reverse($datos);
    }
    public function propietario(){
        return Inertia::render('Propietario');
    }
}