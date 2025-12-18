<?php
namespace App\Http\Controllers;

use App\Models\Servicio;
use App\Models\Calendario;
use App\Models\ServicioCalendario;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class CalendarioController extends Controller
{
    public function index($codServicio, Request $request)
{
    $filters = $request->only(['search']);
    
    $servicio = Servicio::findOrFail($codServicio);

    $calendarios = $servicio->calendarios()
        ->when($filters['search'] ?? null, function ($query, $search) {
            $query->where('diaSemana', 'LIKE', "%{$search}%");
        })
        ->orderBy('diaSemana')
        ->orderBy('horaInicio')
        ->paginate(10)
        ->withQueryString();

    return Inertia::render('Calendario/Index', [
        'servicio' => $servicio,
        'calendarios' => $calendarios,
        'filters' => $filters
    ]);
}

    public function create($codServicio)
    {
        $servicio = Servicio::findOrFail($codServicio);
        
        return Inertia::render('Calendario/Create', [
            'servicio' => $servicio
        ]);
    }

    public function store(Request $request, $codServicio)
    {
        $request->validate([
            'diaSemana' => 'required|string|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado,Domingo',
            'horaInicio' => 'required|date_format:H:i',
            'horaFin' => 'required|date_format:H:i|after:horaInicio',
            'cupoMaximo' => 'required|integer|min:1',
            'estado' => 'boolean'
        ]);

        // Crear el horario
        $calendario = Calendario::create([
            'diaSemana' => $request->diaSemana,
            'horaInicio' => $request->horaInicio,
            'horaFin' => $request->horaFin,
            'cupoMaximo' => $request->cupoMaximo,
            'estado' => $request->estado ?? true
        ]);

        // Asignar al servicio automáticamente
        ServicioCalendario::create([
            'codServicio' => $codServicio,
            'codCalendario' => $calendario->codCalendario
        ]);

        return redirect()->route('calendario.index', $codServicio)
            ->with('success', 'Horario agregado exitosamente.');
    }

    public function edit($codServicio, $codCalendario)
    {
        $servicio = Servicio::findOrFail($codServicio);
        $calendario = Calendario::findOrFail($codCalendario);

        return Inertia::render('Calendario/Edit', [
            'servicio' => $servicio,
            'calendario' => $calendario
        ]);
    }

    public function update(Request $request, $codServicio, $codCalendario)
    {
        $calendario = Calendario::findOrFail($codCalendario);

        $request->validate([
            'diaSemana' => 'required|string|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado,Domingo',
            'horaInicio' => 'required|date_format:H:i',
            'horaFin' => 'required|date_format:H:i|after:horaInicio',
            'cupoMaximo' => 'required|integer|min:1',
            'estado' => 'boolean'
        ]);

        $calendario->update([
            'diaSemana' => $request->diaSemana,
            'horaInicio' => $request->horaInicio,
            'horaFin' => $request->horaFin,
            'cupoMaximo' => $request->cupoMaximo,
            'estado' => $request->estado
        ]);

        return redirect()->route('calendario.index', $codServicio)
            ->with('success', 'Horario actualizado exitosamente.');
    }

    public function destroy($codServicio, $codCalendario)
{
    try {
        DB::beginTransaction();

        // Verificar si existe al menos un registro
        $existe = ServicioCalendario::where('codServicio', $codServicio)
            ->where('codCalendario', $codCalendario)
            ->exists();

        if (!$existe) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException();
        }

        // Eliminar directamente con la consulta (más eficiente)
        ServicioCalendario::where('codServicio', $codServicio)
            ->where('codCalendario', $codCalendario)
            ->delete();

        DB::commit();
        
        return redirect()->route('calendario.index')
            ->with('success', 'Horario eliminado exitosamente.');

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        DB::rollBack();
        
        return redirect()->back()
            ->with('error', 'El horario especificado no existe.');
            
    } catch (\Illuminate\Database\QueryException $e) {
        DB::rollBack();

        if ($e->getCode() == 23503) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar el horario porque tiene registros relacionados.');
        }

        return redirect()->back()
            ->with('error', 'Error al intentar eliminar el horario.');
            
    } catch (\Exception $e) {
        DB::rollBack();

        return redirect()->back()
            ->with('error', 'Error al eliminar el horario: ' . $e->getMessage());
    }
}

    // Método para cambiar estado
    public function updateEstado($codServicio, $codCalendario, Request $request)
    {
        $calendario = Calendario::findOrFail($codCalendario);

        $request->validate([
            'estado' => 'required|boolean'
        ]);

        $calendario->update([
            'estado' => $request->estado
        ]);

        return redirect()->route('calendario.index', $codServicio)
            ->with('success', 'Estado del horario actualizado exitosamente.');
    }
}