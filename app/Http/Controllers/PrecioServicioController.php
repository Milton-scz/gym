<?php

namespace App\Http\Controllers;

use App\Models\PrecioServicio;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PrecioServicioController extends Controller
{
    public function index(Request $request, $codServicio)
    {
        $servicio = Servicio::findOrFail($codServicio);
        
        $filters = $request->only(['search']);
        
        $precios = PrecioServicio::with('servicio')
            ->where('codServicioF', $codServicio)
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $searchTerm = strtolower($search);
                    $q->whereRaw('LOWER(tipo) LIKE ?', ["%{$searchTerm}%"]);
                });
            })
            ->orderBy('tipo')
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('PrecioServicio/Index', [
            'precios' => $precios,
            'servicio' => $servicio,
            'filters' => $filters
        ]);
    }

   public function create($codServicio)
{
    $servicio = Servicio::findOrFail($codServicio);
    
    // Obtener los precios existentes para este servicio
    $existingPrices = PrecioServicio::where('codServicioF', $codServicio)->get();
    
    return Inertia::render('PrecioServicio/Create', [
        'servicio' => $servicio,
        'existingPrices' => $existingPrices
    ]);
}
    public function store(Request $request, $codServicio)
    {
        $servicio = Servicio::findOrFail($codServicio);

        $request->validate([
            'tipo' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0|max:999999.99',
            'estado' => 'required|boolean'
        ]);

        PrecioServicio::create([
            'tipo' => $request->tipo,
            'precio' => $request->precio,
            'estado' => $request->estado,
            'codServicioF' => $codServicio
        ]);

        return redirect()->route('precio-servicio.index', $codServicio)
            ->with('success', 'Precio de servicio creado exitosamente.');
    }

    public function edit($codServicio, $codPrecioServicio)
    {
        $servicio = Servicio::findOrFail($codServicio);
        $precio = PrecioServicio::where('codPrecioServicio', $codPrecioServicio)
            ->where('codServicioF', $codServicio)
            ->firstOrFail();

        return Inertia::render('PrecioServicio/Edit', [
            'precio' => $precio,
            'servicio' => $servicio
        ]);
    }

    public function update(Request $request, $codServicio, $codPrecioServicio)
    {
        $precio = PrecioServicio::where('codPrecioServicio', $codPrecioServicio)
            ->where('codServicioF', $codServicio)
            ->firstOrFail();

        $request->validate([
            'tipo' => 'required|string|max:100',
            'precio' => 'required|numeric|min:0|max:999999.99',
            'estado' => 'required|boolean'
        ]);

        $precio->update([
            'tipo' => $request->tipo,
            'precio' => $request->precio,
            'estado' => $request->estado
        ]);

        return redirect()->route('precio-servicio.index', $codServicio)
            ->with('success', 'Precio de servicio actualizado exitosamente.');
    }

    public function destroy($codServicio, $codPrecioServicio)
    {
        $precio = PrecioServicio::where('codPrecioServicio', $codPrecioServicio)
            ->where('codServicioF', $codServicio)
            ->firstOrFail();

        try {
            $precio->delete();

            return redirect()->route('precio-servicio.index', $codServicio)
                ->with('success', 'Precio de servicio eliminado exitosamente.');

        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23503) {
                return redirect()->route('precio-servicio.index', $codServicio)
                    ->with('error', 'No se puede eliminar el precio porque tiene registros relacionados en el sistema.');
            }
            return redirect()->route('precio-servicio.index', $codServicio)
                ->with('error', 'Error de base de datos al eliminar el precio.');

        } catch (\Exception $e) {
            return redirect()->route('precio-servicio.index', $codServicio)
                ->with('error', 'Ocurrió un error inesperado al eliminar el precio.');
        }
    }
}