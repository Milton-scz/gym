<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['search']);
        
        $categorias = Categoria::query()
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $searchTerm = strtolower($search);
                    $q->whereRaw('LOWER(nombre) LIKE ?', ["%{$searchTerm}%"])
                    ->orWhereRaw('LOWER(descripcion) LIKE ?', ["%{$searchTerm}%"]);
                });
            })
            ->orderBy('nombre')
            ->paginate(5)
            ->withQueryString();
        return Inertia::render('Categoria/Index', [
            'categorias' => $categorias,
            'filters' => $filters
        ]);
    }

    public function create()
    {
        return Inertia::render('Categoria/Create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:Categoria,nombre',
            'descripcion' => 'nullable|string|max:255'
        ]);

        Categoria::create($request->all());

        return redirect()->route('categoria.index')
            ->with('success', 'Categoría creada exitosamente.');
    }

    public function edit($codCategoria)
    {
        $categoria = Categoria::findOrFail($codCategoria);

        return Inertia::render('Categoria/Edit', [
            'categoria' => $categoria
        ]);
    }

    public function update(Request $request, $codCategoria)
    {
        $categoria = Categoria::findOrFail($codCategoria);

        $request->validate([
            'nombre' => 'required|string|max:100|unique:Categoria,nombre,' . $codCategoria . ',codCategoria',
            'descripcion' => 'nullable|string|max:255'
        ]);

        $categoria->update($request->all());

        return redirect()->route('categoria.index')
            ->with('success', 'Categoría actualizada exitosamente.');
    }

    public function destroy($codCategoria)
    {
        $categoria = Categoria::findOrFail($codCategoria);

        try {
            if ($categoria->productos()->exists()) {
                return redirect()->route('categoria.index')
                    ->with('error', 'No se puede eliminar la categoría porque tiene productos asociados. Primero mueva o elimine los productos de esta categoría.');
            }

            $categoria->delete();

            return redirect()->route('categoria.index')
                ->with('success', 'Categoría eliminada exitosamente.');

        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23503) {
                return redirect()->route('categoria.index')
                    ->with('error', 'No se puede eliminar la categoría porque tiene registros relacionados en el sistema.');
            }
            return redirect()->route('categoria.index')
                ->with('error', 'Error de base de datos al eliminar la categoría: ' . $e->getMessage());

        } catch (\Exception $e) {
            return redirect()->route('categoria.index')
                ->with('error', 'Ocurrió un error inesperado al eliminar la categoría.');
        }
    }
}