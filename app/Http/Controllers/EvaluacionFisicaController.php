<?php

namespace App\Http\Controllers;

use App\Models\EvaluacionFisica;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class EvaluacionFisicaController extends Controller
{
    public function index($codUsuario, Request $request)
    {
        $filters = $request->only(['search']);
        
        $evaluaciones = EvaluacionFisica::with('usuario')
            ->where('codUsuarioF', $codUsuario)
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $searchTerm = strtolower($search);
                    $q->whereRaw('LOWER(observacion) LIKE ?', ["%{$searchTerm}%"])
                      ->orWhereHas('usuario', function ($usuarioQuery) use ($searchTerm) {
                          $usuarioQuery->whereRaw('LOWER(nombre) LIKE ?', ["%{$searchTerm}%"])
                                     ->orWhereRaw('LOWER("apellidoPaterno") LIKE ?', ["%{$searchTerm}%"]);
                      });
                });
            })
            ->orderBy('fechaEvaluacion', 'desc')
            ->paginate(5)
            ->withQueryString();

        $cliente = User::findOrFail($codUsuario);

        return Inertia::render('EvaluacionFisica/Index', [
            'evaluaciones' => $evaluaciones,
            'cliente' => $cliente,
            'filters' => $filters
        ]);
    }

    public function create($codUsuario)
    {
        $cliente = User::findOrFail($codUsuario);
        
        return Inertia::render('EvaluacionFisica/Create', [
            'cliente' => $cliente
        ]);
    }

    public function store(Request $request, $codUsuario)
    {
        $request->validate([
            'peso' => 'required|numeric|min:0|max:999.99',
            'altura' => 'required|numeric|min:0|max:3.00',
            'observacion' => 'required|string|max:500',
            'fechaEvaluacion' => 'required|date',
            'fotoProgreso' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        try {
            DB::beginTransaction();

            $evaluacion = EvaluacionFisica::create([
                'peso' => $request->peso,
                'altura' => $request->altura,
                'observacion' => $request->observacion,
                'fechaEvaluacion' => $request->fechaEvaluacion,
                'fotoProgreso' => null, 
                'codUsuarioF' => $codUsuario,
            ]);

            $filePath = null;

            if ($request->hasFile('fotoProgreso')) {
                $file = $request->file('fotoProgreso');
                
                $cliente = User::findOrFail($codUsuario);
                $usuarioNombre = $this->sanitizeFileName($cliente->nombre . '_' . $cliente->apellidoPaterno);
                $fecha = str_replace('-', '', $request->fechaEvaluacion);
                $extension = $file->getClientOriginalExtension();
                
                $fileName = $usuarioNombre . '_' . $fecha . '_EV' . $evaluacion->codEvaluacion . '.' . $extension;
                $filePath = 'EvaluacionesFisicas/' . $fileName;
                
                $directory = public_path('storage/EvaluacionesFisicas');
                if (!file_exists($directory)) {
                    mkdir($directory, 0755, true);
                }
                
                $file->move($directory, $fileName);
                
                $evaluacion->update([
                    'fotoProgreso' => $filePath,
                ]);
            }

            DB::commit();

            return redirect()->route('evaluacion-fisica.index', $codUsuario)
                ->with('success', 'Evaluación física creada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al crear la evaluación física: ' . $e->getMessage());
        }
    }

    public function edit($codUsuario, $codEvaluacion)
    {
        $evaluacion = EvaluacionFisica::where('codUsuarioF', $codUsuario)
            ->findOrFail($codEvaluacion);
        $cliente = User::findOrFail($codUsuario);

        return Inertia::render('EvaluacionFisica/Edit', [
            'evaluacion' => $evaluacion,
            'cliente' => $cliente
        ]);
    }

    public function update(Request $request, $codUsuario, $codEvaluacion)
    {
        $evaluacion = EvaluacionFisica::where('codUsuarioF', $codUsuario)
            ->findOrFail($codEvaluacion);

        $request->validate([
            'peso' => 'required|numeric|min:0|max:999.99',
            'altura' => 'required|numeric|min:0|max:3.00',
            'observacion' => 'required|string|max:500',
            'fechaEvaluacion' => 'required|date',
            'fotoProgreso' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        try {
            DB::beginTransaction();

            $newFilePath = $evaluacion->fotoProgreso;

            if ($request->hasFile('fotoProgreso')) {
                $file = $request->file('fotoProgreso');
    
                $cliente = User::findOrFail($codUsuario);
                $usuarioNombre = $this->sanitizeFileName($cliente->nombre . '_' . $cliente->apellidoPaterno);
                $fecha = str_replace('-', '', $request->fechaEvaluacion);
                $extension = $file->getClientOriginalExtension();
                
                $fileName = $usuarioNombre . '_' . $fecha . '_EV' . $codEvaluacion . '.' . $extension;
                $filePath = 'EvaluacionesFisicas/' . $fileName;
                
                $directory = public_path('storage/EvaluacionesFisicas');
                if (!file_exists($directory)) {
                    mkdir($directory, 0755, true);
                }
                
                $file->move($directory, $fileName);
                $newFilePath = $filePath;
                if ($evaluacion->fotoProgreso && $evaluacion->fotoProgreso !== $newFilePath) {
                    $oldFilePath = public_path('storage/'.$evaluacion->fotoProgreso);
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
            }

            $evaluacion->update([
                'peso' => $request->peso,
                'altura' => $request->altura,
                'observacion' => $request->observacion,
                'fechaEvaluacion' => $request->fechaEvaluacion,
                'fotoProgreso' => $newFilePath,
            ]);

            DB::commit();

            return redirect()->route('evaluacion-fisica.index', $codUsuario)
                ->with('success', 'Evaluación física actualizada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al actualizar la evaluación física: ' . $e->getMessage());
        }
    }

    public function destroy($codUsuario, $codEvaluacion)
    {
        $evaluacion = EvaluacionFisica::where('codUsuarioF', $codUsuario)
            ->findOrFail($codEvaluacion);

        try {
            DB::beginTransaction();

            // Eliminar archivo si existe
            if ($evaluacion->fotoProgreso) {
                $filePath = public_path('storage/'.$evaluacion->fotoProgreso);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            $evaluacion->delete();

            DB::commit();

            return redirect()->route('evaluacion-fisica.index', $codUsuario)
                ->with('success', 'Evaluación física eliminada exitosamente.');

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            if ($e->getCode() == 23503) {
                return redirect()->route('evaluacion-fisica.index', $codUsuario)
                    ->with('error', 'No se puede eliminar la evaluación física porque tiene registros relacionados en el sistema.');
            }
            return redirect()->route('evaluacion-fisica.index', $codUsuario)
                ->with('error', 'Error de base de datos al eliminar la evaluación física.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('evaluacion-fisica.index', $codUsuario)
                ->with('error', 'Ocurrió un error inesperado al eliminar la evaluación física.');
        }
    }

    private function sanitizeFileName($name)
    {
        $name = str_replace(' ', '_', $name);
        $name = preg_replace('/[^A-Za-z0-9_\-]/', '', $name);
        $name = preg_replace('/_{2,}/', '_', $name);
        return trim($name, '_');
    }
}