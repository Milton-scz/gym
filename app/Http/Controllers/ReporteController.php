<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Membresia;
use App\Models\Compra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ReporteController extends Controller
{
    public function ventas(Request $request)
    {
        try {
            $filters = $request->only(['year', 'month']);

            $year = $filters['year'] ?? date('Y');
            $month = $filters['month'] ?? 'all';

            \Log::info("Filtros aplicados - Año: $year, Mes: $month");

    
            $ventasMensuales = $this->getVentasMensuales($year, $month);
            
            $ventasDiarias = ($month !== 'all') ? $this->getVentasDiarias($year, $month) : collect([]);

            $estadisticas = $this->getEstadisticasVentas($year, $month);

            \Log::info("Datos encontrados - Ventas mensuales: " . $ventasMensuales->count() . ", Ventas diarias: " . $ventasDiarias->count());

            return Inertia::render('Reporte/Ventas', [
                'ventasMensuales' => $ventasMensuales,
                'ventasDiarias' => $ventasDiarias,
                'estadisticas' => $estadisticas,
                'filters' => [
                    'year' => $year,
                    'month' => $month
                ],
                'years' => $this->obtenerAniosDisponibles('Venta', 'fechaVenta')
            ]);

        } catch (\Exception $e) {
            \Log::error('Error en reporte de ventas: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error al generar el reporte de ventas: ' . $e->getMessage());
        }
    }

    private function getVentasMensuales($year, $month)
    {
        $query = Venta::query();
        
        $query->whereYear('fechaVenta', $year);
        
        if ($month !== 'all') {
            $query->whereMonth('fechaVenta', $month);
        }

        $resultados = $query->selectRaw('
            EXTRACT(YEAR FROM "fechaVenta") as año,
            EXTRACT(MONTH FROM "fechaVenta") as mes,
            TO_CHAR("fechaVenta", \'TMMonth\') as nombre_mes,
            COUNT(*) as total_ventas,
            COALESCE(SUM("total"), 0) as ingresos_totales,
            COALESCE(AVG("total"), 0) as promedio_venta
        ')
        ->groupByRaw('EXTRACT(YEAR FROM "fechaVenta"), EXTRACT(MONTH FROM "fechaVenta"), TO_CHAR("fechaVenta", \'TMMonth\')')
        ->orderBy('mes')
        ->get();

        \Log::info("Consulta mensual ejecutada. Resultados: " . $resultados->count());

        return $resultados->map(function($item) {
            $item->nombre_mes = $this->traducirMes($item->nombre_mes);
            return $item;
        });
    }

    private function getVentasDiarias($year, $month)
    {
        $resultados = Venta::whereYear('fechaVenta', $year)
            ->whereMonth('fechaVenta', $month)
            ->selectRaw('
                "fechaVenta",
                COUNT(*) as total_ventas,
                COALESCE(SUM("total"), 0) as ingresos_totales,
                COALESCE(AVG("total"), 0) as promedio_venta
            ')
            ->groupBy('fechaVenta')
            ->orderBy('fechaVenta', 'desc')
            ->get();

        \Log::info("Consulta diaria ejecutada. Resultados: " . $resultados->count());

        return $resultados;
    }

    private function getEstadisticasVentas($year, $month)
    {
        $query = Venta::whereYear('fechaVenta', $year);
        
        if ($month !== 'all') {
            $query->whereMonth('fechaVenta', $month);
        }

        $stats = $query->selectRaw('
            COUNT(*) as total_ventas,
            COALESCE(SUM("total"), 0) as ingresos_totales,
            COALESCE(AVG("total"), 0) as venta_promedio
        ')->first();

        $mesMasVentas = $this->obtenerMesMasVentas($year, $month);

        return [
            'total_ventas' => $stats->total_ventas ?? 0,
            'ingresos_totales' => $stats->ingresos_totales ?? 0,
            'venta_promedio' => $stats->venta_promedio ?? 0,
            'mes_mas_ventas' => $mesMasVentas ? [
                'mes' => $this->traducirMes($mesMasVentas->mes),
                'total_ventas' => $mesMasVentas->total_ventas
            ] : null
        ];
    }


    public function membresias(Request $request)
    {
        try {
            $filters = $request->only(['year', 'month']);

            $year = $filters['year'] ?? date('Y');
            $month = $filters['month'] ?? 'all';

            $membresiasMensuales = $this->getMembresiasMensuales($year, $month);
            $membresiasDiarias = ($month !== 'all') ? $this->getMembresiasDiarias($year, $month) : collect([]);
            $estadisticas = $this->getEstadisticasMembresias($year, $month);

            return Inertia::render('Reporte/Membresias', [
                'membresiasMensuales' => $membresiasMensuales,
                'membresiasDiarias' => $membresiasDiarias,
                'estadisticas' => $estadisticas,
                'filters' => [
                    'year' => $year,
                    'month' => $month
                ],
                'years' => $this->obtenerAniosDisponibles('Membresia', 'fechaRegistro')
            ]);

        } catch (\Exception $e) {
            \Log::error('Error en reporte de membresías: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error al generar el reporte de membresías: ' . $e->getMessage());
        }
    }

    private function getMembresiasMensuales($year, $month)
    {
        $query = Membresia::whereYear('fechaRegistro', $year);
        
        if ($month !== 'all') {
            $query->whereMonth('fechaRegistro', $month);
        }

        $resultados = $query->selectRaw('
            EXTRACT(YEAR FROM "fechaRegistro") as año,
            EXTRACT(MONTH FROM "fechaRegistro") as mes,
            TO_CHAR("fechaRegistro", \'TMMonth\') as nombre_mes,
            COUNT(*) as total_membresias,
            COALESCE(SUM("costoTotal"), 0) as ingresos_totales,
            COALESCE(AVG("costoTotal"), 0) as promedio_membresia
        ')
        ->groupByRaw('EXTRACT(YEAR FROM "fechaRegistro"), EXTRACT(MONTH FROM "fechaRegistro"), TO_CHAR("fechaRegistro", \'TMMonth\')')
        ->orderBy('mes')
        ->get();

        return $resultados->map(function($item) {
            $item->nombre_mes = $this->traducirMes($item->nombre_mes);
            return $item;
        });
    }

    private function getMembresiasDiarias($year, $month)
    {
        return Membresia::whereYear('fechaRegistro', $year)
            ->whereMonth('fechaRegistro', $month)
            ->selectRaw('
                "fechaRegistro",
                COUNT(*) as total_membresias,
                COALESCE(SUM("costoTotal"), 0) as ingresos_totales
            ')
            ->groupBy('fechaRegistro')
            ->orderBy('fechaRegistro', 'desc')
            ->get();
    }

    private function getEstadisticasMembresias($year, $month)
    {
        $query = Membresia::whereYear('fechaRegistro', $year);
        
        if ($month !== 'all') {
            $query->whereMonth('fechaRegistro', $month);
        }

        $stats = $query->selectRaw('
            COUNT(*) as total_membresias,
            COALESCE(SUM("costoTotal"), 0) as ingresos_totales,
            COALESCE(AVG("costoTotal"), 0) as membresia_promedio
        ')->first();

        $mesMasMembresias = $this->obtenerMesMasMembresias($year, $month);

        return [
            'total_membresias' => $stats->total_membresias ?? 0,
            'ingresos_totales' => $stats->ingresos_totales ?? 0,
            'membresia_promedio' => $stats->membresia_promedio ?? 0,
            'mes_mas_membresias' => $mesMasMembresias ? [
                'mes' => $this->traducirMes($mesMasMembresias->mes),
                'total_membresias' => $mesMasMembresias->total_membresias
            ] : null
        ];
    }

    public function compras(Request $request)
    {
        try {
            $filters = $request->only(['year', 'month']);

            $year = $filters['year'] ?? date('Y');
            $month = $filters['month'] ?? 'all';

            $comprasMensuales = $this->getComprasMensuales($year, $month);
            $comprasDiarias = ($month !== 'all') ? $this->getComprasDiarias($year, $month) : collect([]);
            $estadisticas = $this->getEstadisticasCompras($year, $month);

            return Inertia::render('Reporte/Compras', [
                'comprasMensuales' => $comprasMensuales,
                'comprasDiarias' => $comprasDiarias,
                'estadisticas' => $estadisticas,
                'filters' => [
                    'year' => $year,
                    'month' => $month
                ],
                'years' => $this->obtenerAniosDisponibles('Compra', 'fechaCompra')
            ]);

        } catch (\Exception $e) {
            \Log::error('Error en reporte de compras: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error al generar el reporte de compras: ' . $e->getMessage());
        }
    }

    private function getComprasMensuales($year, $month)
    {
        $query = Compra::whereYear('fechaCompra', $year);
        
        if ($month !== 'all') {
            $query->whereMonth('fechaCompra', $month);
        }

        $resultados = $query->selectRaw('
            EXTRACT(YEAR FROM "fechaCompra") as año,
            EXTRACT(MONTH FROM "fechaCompra") as mes,
            TO_CHAR("fechaCompra", \'TMMonth\') as nombre_mes,
            COUNT(*) as total_compras,
            COALESCE(SUM("total"), 0) as gastos_totales,
            COALESCE(AVG("total"), 0) as promedio_compra
        ')
        ->groupByRaw('EXTRACT(YEAR FROM "fechaCompra"), EXTRACT(MONTH FROM "fechaCompra"), TO_CHAR("fechaCompra", \'TMMonth\')')
        ->orderBy('mes')
        ->get();

        return $resultados->map(function($item) {
            $item->nombre_mes = $this->traducirMes($item->nombre_mes);
            return $item;
        });
    }

    private function getComprasDiarias($year, $month)
    {
        return Compra::whereYear('fechaCompra', $year)
            ->whereMonth('fechaCompra', $month)
            ->selectRaw('
                "fechaCompra",
                COUNT(*) as total_compras,
                COALESCE(SUM("total"), 0) as gastos_totales
            ')
            ->groupBy('fechaCompra')
            ->orderBy('fechaCompra', 'desc')
            ->get();
    }

    private function getEstadisticasCompras($year, $month)
    {
        $query = Compra::whereYear('fechaCompra', $year);
        
        if ($month !== 'all') {
            $query->whereMonth('fechaCompra', $month);
        }

        $stats = $query->selectRaw('
            COUNT(*) as total_compras,
            COALESCE(SUM("total"), 0) as gastos_totales,
            COALESCE(AVG("total"), 0) as compra_promedio
        ')->first();

        $mesMasCompras = $this->obtenerMesMasCompras($year, $month);

        return [
            'total_compras' => $stats->total_compras ?? 0,
            'gastos_totales' => $stats->gastos_totales ?? 0,
            'compra_promedio' => $stats->compra_promedio ?? 0,
            'mes_mas_compras' => $mesMasCompras ? [
                'mes' => $this->traducirMes($mesMasCompras->mes),
                'total_compras' => $mesMasCompras->total_compras
            ] : null
        ];
    }

    private function obtenerAniosDisponibles($tabla, $campoFecha)
    {
        return DB::table($tabla)
            ->selectRaw('EXTRACT(YEAR FROM "' . $campoFecha . '") as año')
            ->distinct()
            ->orderBy('año', 'desc')
            ->pluck('año');
    }

    private function obtenerMesMasVentas($year, $month = 'all')
    {
        $query = Venta::whereYear('fechaVenta', $year);
        
        if ($month !== 'all') {
            $query->whereMonth('fechaVenta', $month);
        }

        return $query->selectRaw('
            TO_CHAR("fechaVenta", \'TMMonth\') as mes,
            COUNT(*) as total_ventas
        ')
        ->groupByRaw('EXTRACT(MONTH FROM "fechaVenta"), TO_CHAR("fechaVenta", \'TMMonth\')')
        ->orderBy('total_ventas', 'desc')
        ->first();
    }

    private function obtenerMesMasMembresias($year, $month = 'all')
    {
        $query = Membresia::whereYear('fechaRegistro', $year);
        
        if ($month !== 'all') {
            $query->whereMonth('fechaRegistro', $month);
        }

        return $query->selectRaw('
            TO_CHAR("fechaRegistro", \'TMMonth\') as mes,
            COUNT(*) as total_membresias
        ')
        ->groupByRaw('EXTRACT(MONTH FROM "fechaRegistro"), TO_CHAR("fechaRegistro", \'TMMonth\')')
        ->orderBy('total_membresias', 'desc')
        ->first();
    }

    private function obtenerMesMasCompras($year, $month = 'all')
    {
        $query = Compra::whereYear('fechaCompra', $year);
        
        if ($month !== 'all') {
            $query->whereMonth('fechaCompra', $month);
        }

        return $query->selectRaw('
            TO_CHAR("fechaCompra", \'TMMonth\') as mes,
            COUNT(*) as total_compras
        ')
        ->groupByRaw('EXTRACT(MONTH FROM "fechaCompra"), TO_CHAR("fechaCompra", \'TMMonth\')')
        ->orderBy('total_compras', 'desc')
        ->first();
    }

    private function traducirMes($mesIngles)
    {
        $meses = [
            'January' => 'Enero',
            'February' => 'Febrero',
            'March' => 'Marzo',
            'April' => 'Abril',
            'May' => 'Mayo',
            'June' => 'Junio',
            'July' => 'Julio',
            'August' => 'Agosto',
            'September' => 'Septiembre',
            'October' => 'Octubre',
            'November' => 'Noviembre',
            'December' => 'Diciembre'
        ];

        return $meses[trim($mesIngles)] ?? $mesIngles;
    }
}