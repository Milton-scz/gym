<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class ServicioController extends Controller
{
    public function index(Request $request)
    {
        try {
            $filters = $request->only(['search']);

            $servicios = Servicio::query()
                ->when($filters['search'] ?? null, function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('nombre', 'like', '%' . $search . '%')
                          ->orWhere('descripcion', 'like', '%' . $search . '%');
                    });
                })
                ->orderBy('codServicio', 'asc')
                ->paginate(5)
                ->withQueryString();

            return Inertia::render('Servicio/Index', [
                'servicios' => $servicios,
                'filters' => $filters
            ]);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar los servicios: ' . $e->getMessage());
        }
    }
    public function create()
    {
        try {
            return Inertia::render('Servicio/Create');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar el formulario de creación: ' . $e->getMessage());
        }
    }
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nombre' => 'required|string|max:255|unique:Servicio,nombre',
                'descripcion' => 'required|string|max:500',
                'estado' => 'required|boolean'
            ]);

            DB::beginTransaction();

            $servicio = Servicio::create($validated);

            DB::commit();

            return redirect()->route('servicio.index')
                ->with('success', 'Servicio creado exitosamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al crear el servicio: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        try {
            $servicio = Servicio::findOrFail($id);

            return Inertia::render('Servicio/Edit', [
                'servicio' => $servicio
            ]);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Servicio no encontrado: ' . $e->getMessage());
        }
    }

    public function update(Request $request, string $id)
    {
        try {
            $servicio = Servicio::findOrFail($id);

            $validated = $request->validate([
                'nombre' => 'required|string|max:255|unique:Servicio,nombre,' . $servicio->codServicio . ',codServicio',
                'descripcion' => 'required|string|max:500',
                'estado' => 'required|boolean'
            ]);

            DB::beginTransaction();

            $servicio->update($validated);

            DB::commit();

            return redirect()->route('servicio.index')
                ->with('success', 'Servicio actualizado exitosamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al actualizar el servicio: ' . $e->getMessage())
                ->withInput();
        }
    }
    public function destroy(string $id)
    {
        $servicio = Servicio::findOrFail($id);

        try {

            DB::beginTransaction();

            $servicio->delete();

            DB::commit();

            return redirect()->route('servicio.index')
                ->with('success', 'Servicio eliminado exitosamente.');

        } catch (\Illuminate\Database\QueryException $e) {

            DB::rollBack();

            // Error 23503 → violación de clave foránea (tiene relaciones)
            if ($e->getCode() == 23503) {
                return redirect()->back()
                    ->with('error', 'No se puede eliminar el servicio porque tiene registros relacionados.');
            }

            return redirect()->back()
                ->with('error', 'Ocurrió un error al intentar eliminar el servicio.');
        } 
        catch (\Exception $e) {

            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Error al eliminar el servicio: ' . $e->getMessage());
        }
    }

    public function updateEstado(Request $request, string $id)
    {
        try {
            $servicio = Servicio::findOrFail($id);

            $validated = $request->validate([
                'estado' => 'required|boolean'
            ]);

            DB::beginTransaction();

            $servicio->update($validated);

            DB::commit();

            $estadoTexto = $servicio->estado ? 'activado' : 'desactivado';
            
            return redirect()->route('servicio.index')
                ->with('success', "Servicio {$estadoTexto} exitosamente.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('servicio.index')
                ->with('error', 'Error al actualizar el estado: ' . $e->getMessage());
        }
    }
    public function getActiveServices()
    {
        try {
            $servicios = Servicio::where('estado', true)
                ->select('codServicio', 'nombre')
                ->orderBy('nombre')
                ->get();

            return redirect()->back()->with('servicios_activos', $servicios);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al cargar los servicios activos: ' . $e->getMessage());
        }
    }

    public function getStatistics()
    {
        try {
            $totalServicios = Servicio::count();
            $serviciosActivos = Servicio::where('estado', true)->count();
            $serviciosInactivos = Servicio::where('estado', false)->count();

            $estadisticas = [
                'total' => $totalServicios,
                'activos' => $serviciosActivos,
                'inactivos' => $serviciosInactivos,
                'porcentaje_activos' => $totalServicios > 0 ? round(($serviciosActivos / $totalServicios) * 100, 2) : 0
            ];
            return redirect()->route('servicio.index')
                ->with('estadisticas', $estadisticas);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al obtener estadísticas: ' . $e->getMessage());
        }
    }
}