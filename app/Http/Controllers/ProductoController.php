<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['search']);
        
        $productos = Producto::with('categoria')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $searchTerm = strtolower($search);
                    $q->whereRaw('LOWER(nombre) LIKE ?', ["%{$searchTerm}%"])
                      ->orWhereRaw('LOWER(descripcion) LIKE ?', ["%{$searchTerm}%"])
                      ->orWhereRaw('LOWER("codProducto") LIKE ?', ["%{$searchTerm}%"])
                      ->orWhereHas('categoria', function ($categoriaQuery) use ($searchTerm) {
                          $categoriaQuery->whereRaw('LOWER(nombre) LIKE ?', ["%{$searchTerm}%"]);
                      });
                });
            })
            ->orderBy('nombre')
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('Producto/Index', [
            'productos' => $productos,
            'filters' => $filters
        ]);
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();
        
        return Inertia::render('Producto/Create', [
            'categorias' => $categorias
        ]);
    }

    public function store(Request $request)
    {
        {
            $request->validate([
                'codProducto' => 'required|string|max:50|unique:Producto,codProducto',
                'nombre' => 'required|string|max:100',
                'descripcion' => 'required|string|max:255',
                'precio' => 'required|numeric|min:0|max:999999.99',
                'stock' => 'required|integer|min:0',
                'imagenProducto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'codCategoriaF' => 'required|exists:Categoria,codCategoria'
            ]);

            $imageUrl = null;

            if ($request->hasFile('imagenProducto')) {
                $file = $request->file('imagenProducto');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('storage/uploads'), $fileName);
                $imageUrl = $fileName;
            }

            Producto::create([
                'codProducto' => $request->codProducto,
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'precio' => $request->precio,
                'stock' => $request->stock,
                'codCategoriaF' => $request->codCategoriaF,
                'imagenProducto' => $imageUrl,
            ]);

            return redirect()->route('producto.index')
                ->with('success', 'Producto creado exitosamente.');
        }

    }

     public function edit($codProducto)
    {
        $producto = Producto::with('categoria')->findOrFail($codProducto);
        $categorias = Categoria::orderBy('nombre')->get();

        return Inertia::render('Producto/Edit', [
            'producto' => $producto,
            'categorias' => $categorias
        ]);
    }

    public function update(Request $request, $codProducto)
    {
        $producto = Producto::findOrFail($codProducto);

        $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0|max:999999.99',
            'stock' => 'required|integer|min:0',
            'codCategoriaF' => 'required|exists:Categoria,codCategoria',
            'imagenProducto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120'
        ]);

        if ($request->hasFile('imagenProducto')) {
            // Eliminar la imagen anterior si existe
            if ($producto->imagenProducto) {
                $oldImagePath = public_path('storage/uploads/' . $producto->imagenProducto);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Guardar la nueva imagen
            $file = $request->file('imagenProducto');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/uploads'), $fileName);
            $producto->imagenProducto = $fileName;
        }
        $producto->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'codCategoriaF' => $request->codCategoriaF,
        ]);

        return redirect()->route('producto.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }


    public function destroy($codProducto)
    {
        $producto = Producto::findOrFail($codProducto);

        try {
            // if ($producto->ventas()->exists()) {
            //     return redirect()->route('producto.index')
            //         ->with('error', 'No se puede eliminar el producto porque tiene ventas asociadas. Primero elimine las ventas relacionadas.');
            // }
            if ($producto->imagenProducto) {
                $imagePath = public_path('storage/uploads/' . $producto->imagenProducto);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $producto->delete();

            return redirect()->route('producto.index')
                ->with('success', 'Producto eliminado exitosamente.');

        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23503) {
                return redirect()->route('producto.index')
                    ->with('error', 'No se puede eliminar el producto porque tiene registros relacionados en el sistema.');
            }
            return redirect()->route('producto.index')
                ->with('error', 'Error de base de datos al eliminar el producto.');

        } catch (\Exception $e) {
            return redirect()->route('producto.index')
                ->with('error', 'Ocurrió un error inesperado al eliminar el producto.');
        }
    }
}