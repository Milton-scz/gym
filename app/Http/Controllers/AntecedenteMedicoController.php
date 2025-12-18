<?php

namespace App\Http\Controllers;

use App\Models\AntecedenteMedico;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AntecedenteMedicoController extends Controller
{
    public function index($codUsuario, Request $request)
    {
        $filters = $request->only(['search']);
        
        $antecedentes = AntecedenteMedico::with('usuario')
            ->where('codUsuarioF', $codUsuario)
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $searchTerm = strtolower($search);
                    $q->whereRaw('LOWER("enfermedadBase") LIKE ?', ["%{$searchTerm}%"])
                      ->orWhereRaw('LOWER("operacionLesion") LIKE ?', ["%{$searchTerm}%"])
                      ->orWhereHas('usuario', function ($usuarioQuery) use ($searchTerm) {
                          $usuarioQuery->whereRaw('LOWER(nombre) LIKE ?', ["%{$searchTerm}%"])
                                     ->orWhereRaw('LOWER("apellidoPaterno") LIKE ?', ["%{$searchTerm}%"]);
                      });
                });
            })
            ->orderBy('fechaRegistro', 'desc')
            ->paginate(5)
            ->withQueryString();

        $cliente = User::findOrFail($codUsuario);

        return Inertia::render('AntecedenteMedico/Index', [
            'antecedentes' => $antecedentes,
            'cliente' => $cliente,
            'filters' => $filters
        ]);
    }

    public function create($codUsuario)
    {
        $cliente = User::findOrFail($codUsuario);
        
        return Inertia::render('AntecedenteMedico/Create', [
            'cliente' => $cliente
        ]);
    }

    public function store(Request $request, $codUsuario)
    {
        $request->validate([
            'enfermedadBase' => 'required|string|max:255',
            'operacionLesion' => 'required|string|max:255',
            'fechaRegistro' => 'required|date',
        ]);

        AntecedenteMedico::create([
            'enfermedadBase' => $request->enfermedadBase,
            'operacionLesion' => $request->operacionLesion,
            'fechaRegistro' => $request->fechaRegistro,
            'codUsuarioF' => $codUsuario,
        ]);

        return redirect()->route('antecedente-medico.index', $codUsuario)
            ->with('success', 'Antecedente médico creado exitosamente.');
    }

    public function edit($codUsuario, $codAntecedente)
    {
        $antecedente = AntecedenteMedico::where('codUsuarioF', $codUsuario)
            ->findOrFail($codAntecedente);
        $cliente = User::findOrFail($codUsuario);

        return Inertia::render('AntecedenteMedico/Edit', [
            'antecedente' => $antecedente,
            'cliente' => $cliente
        ]);
    }

    public function update(Request $request, $codUsuario, $codAntecedente)
    {
        $antecedente = AntecedenteMedico::where('codUsuarioF', $codUsuario)
            ->findOrFail($codAntecedente);

        $request->validate([
            'enfermedadBase' => 'required|string|max:255',
            'operacionLesion' => 'required|string|max:255',
            'fechaRegistro' => 'required|date',
        ]);

        $antecedente->update([
            'enfermedadBase' => $request->enfermedadBase,
            'operacionLesion' => $request->operacionLesion,
            'fechaRegistro' => $request->fechaRegistro,
        ]);

        return redirect()->route('antecedente-medico.index', $codUsuario)
            ->with('success', 'Antecedente médico actualizado exitosamente.');
    }

    public function destroy($codUsuario, $codAntecedente)
    {
        $antecedente = AntecedenteMedico::where('codUsuarioF', $codUsuario)
            ->findOrFail($codAntecedente);

        try {
            $antecedente->delete();

            return redirect()->route('antecedente-medico.index', $codUsuario)
                ->with('success', 'Antecedente médico eliminado exitosamente.');

        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23503) {
                return redirect()->route('antecedente-medico.index', $codUsuario)
                    ->with('error', 'No se puede eliminar el antecedente médico porque tiene registros relacionados en el sistema.');
            }
            return redirect()->route('antecedente-medico.index', $codUsuario)
                ->with('error', 'Error de base de datos al eliminar el antecedente médico.');

        } catch (\Exception $e) {
            return redirect()->route('antecedente-medico.index', $codUsuario)
                ->with('error', 'Ocurrió un error inesperado al eliminar el antecedente médico.');
        }
    }
}