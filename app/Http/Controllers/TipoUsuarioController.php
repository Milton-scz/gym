<?php

namespace App\Http\Controllers;

use App\Models\TipoUsuario;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TipoUsuarioController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['search']);
        
        $tiposUsuario = TipoUsuario::query()
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $searchTerm = strtolower($search);
                    $q->whereRaw('LOWER(nombre) LIKE ?', ["%{$searchTerm}%"])
                      ->orWhereRaw('LOWER(descripcion) LIKE ?', ["%{$searchTerm}%"]);
                });
            })
            ->orderBy('codTipoUsuario')
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('TipoUsuario/Index', [
            'tiposUsuario' => $tiposUsuario,
            'filters' => $filters
        ]);
    }

    public function create()
    {
        return Inertia::render('TipoUsuario/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:TipoUsuario,nombre',
            'descripcion' => 'nullable|string|max:255'
        ]);

        TipoUsuario::create($request->all());

        return redirect()->route('tipoUsuario.index')
            ->with('success', 'Tipo de usuario creado exitosamente.');
    }

    public function edit($codTipoUsuario)
    {
        $tipoUsuario = TipoUsuario::findOrFail($codTipoUsuario);

        return Inertia::render('TipoUsuario/Edit', [
            'tipoUsuario' => $tipoUsuario
        ]);
    }

    public function update(Request $request, $codTipoUsuario)
    {
        $tipoUsuario = TipoUsuario::findOrFail($codTipoUsuario);

        $request->validate([
            'nombre' => 'required|string|max:100|unique:TipoUsuario,nombre,' . $codTipoUsuario . ',codTipoUsuario',
            'descripcion' => 'nullable|string|max:255'
        ]);

        $tipoUsuario->update($request->all());

        return redirect()->route('tipoUsuario.index')
            ->with('success', 'Tipo de usuario actualizado exitosamente.');
    }

    public function destroy($codTipoUsuario)
    {
        $tipoUsuario = TipoUsuario::findOrFail($codTipoUsuario);

        try {
            if ($tipoUsuario->usuarios()->exists()) {
                return redirect()->route('tipoUsuario.index')
                    ->with('error', 'No se puede eliminar el tipo de usuario porque tiene usuarios asociados. Primero cambie el tipo de usuario de los usuarios relacionados.');
            }
            if (in_array($tipoUsuario->codTipoUsuario, [1, 2, 3])) { 
                return redirect()->route('tipoUsuario.index')
                    ->with('error', 'No se puede eliminar este tipo de usuario del sistema.');
            }

            $tipoUsuario->delete();

            return redirect()->route('tipoUsuario.index')
                ->with('success', 'Tipo de usuario eliminado exitosamente.');

        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23503) {
                return redirect()->route('tipoUsuario.index')
                    ->with('error', 'No se puede eliminar el tipo de usuario porque tiene registros relacionados en el sistema.');
            }
            return redirect()->route('tipoUsuario.index')
                ->with('error', 'Error de base de datos al eliminar el tipo de usuario: ' . $e->getMessage());

        } catch (\Exception $e) {
            return redirect()->route('tipoUsuario.index')
                ->with('error', 'Ocurrió un error inesperado al eliminar el tipo de usuario.');
        }
    }
       public function listarTodos()
    {
        $tiposUsuario = TipoUsuario::all();
        return response()->json($tiposUsuario, 200);
    }
    
}