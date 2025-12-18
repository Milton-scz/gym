<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CompraController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Compra::with(['usuario', 'detalles.producto'])
                ->withCount('detalles');

            // Búsqueda
            if ($request->has('search') && $request->search != '') {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('codCompra', 'like', "%{$search}%")
                      ->orWhere('fechaCompra', 'like', "%{$search}%")
                      ->orWhere('total', 'like', "%{$search}%")
                      ->orWhereHas('usuario', function($q2) use ($search) {
                          $q2->where('nombre', 'like', "%{$search}%")
                             ->orWhere('apellidoPaterno', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            }

            // Ordenamiento
            $query->orderBy('fechaCompra', 'desc')
                  ->orderBy('codCompra', 'desc');

            $compras = $query->paginate(5);

            return inertia('Compra/Index', [
                'compras' => $compras,
                'filters' => $request->only(['search'])
            ]);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al cargar las compras: ' . $e->getMessage());
        }
    }
    public function create()
    {
        try {
            $usuarios = User::where('activo', true)
                ->where('codTipoUsuarioF', 3)
                ->get(['codigo', 'nombre', 'apellidoPaterno', 'email']);

            $productos = Producto::all();

            return inertia('Compra/Create', [
                'usuarios' => $usuarios,
                'productos' => $productos
            ]);

        } catch (\Exception $e) {
            return redirect()->route('compras.index')
                ->with('error', 'Error al cargar el formulario: ' . $e->getMessage());
        }
    }
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $validator = Validator::make($request->all(), [
                'fechaCompra' => 'required|date',
                'codUsuarioF' => 'required|exists:users,codigo',
                'productos' => 'required|array|min:1',
                'productos.*.codProducto' => 'required|exists:Producto,codProducto',
                'productos.*.cantidad' => 'required|integer|min:1',
                'productos.*.precio' => 'required|numeric|min:0'
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // Calcular total
            $total = collect($request->productos)->sum(function($producto) {
                return $producto['cantidad'] * $producto['precio'];
            });

            // Crear compra
            $compra = Compra::create([
                'fechaCompra' => $request->fechaCompra,
                'total' => $total,
                'codUsuarioF' => $request->codUsuarioF
            ]);

            // Crear detalles de compra
            foreach ($request->productos as $producto) {
                DetalleCompra::create([
                    'codCompra' => $compra->codCompra,
                    'codProducto' => $producto['codProducto'],
                    'cantidad' => $producto['cantidad'],
                    'subTotal' => $producto['cantidad'] * $producto['precio']
                ]);

                // Actualizar stock del producto
                $productoModel = Producto::find($producto['codProducto']);
                $productoModel->stock += $producto['cantidad'];
                $productoModel->save();
            }

            DB::commit();

            return redirect()->route('compras.index')
                ->with('success', 'Compra registrada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al registrar la compra: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($codCompra)
    {
        try {
            $compra = Compra::with(['usuario', 'detalles.producto'])
                ->findOrFail($codCompra);

            return inertia('Compra/Show', [
                'compra' => $compra
            ]);

        } catch (\Exception $e) {
            return redirect()->route('compras.index')
                ->with('error', 'Compra no encontrada: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($codCompra)
    {
        try {
            $compra = Compra::with(['detalles.producto'])->findOrFail($codCompra);
            
            $usuarios = User::where('activo', true)
                ->where('codTipoUsuarioF', 1)
                ->get(['codigo', 'nombre', 'apellidoPaterno', 'email']);

            $productos = Producto::where('activo', true)
                ->get(['codProducto', 'nombre', 'precio', 'stock']);

            return inertia('Compras/Edit', [
                'compra' => $compra,
                'usuarios' => $usuarios,
                'productos' => $productos
            ]);

        } catch (\Exception $e) {
            return redirect()->route('compras.index')
                ->with('error', 'Error al cargar el formulario: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $codCompra)
    {
        try {
            DB::beginTransaction();

            $compra = Compra::findOrFail($codCompra);

            $validator = Validator::make($request->all(), [
                'fechaCompra' => 'required|date',
                'codUsuarioF' => 'required|exists:users,codigo',
                'productos' => 'required|array|min:1',
                'productos.*.codProducto' => 'required|exists:Producto,codProducto',
                'productos.*.cantidad' => 'required|integer|min:1',
                'productos.*.precio' => 'required|numeric|min:0'
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // Revertir stock anterior
            foreach ($compra->detalles as $detalle) {
                $producto = Producto::find($detalle->codProducto);
                $producto->stock -= $detalle->cantidad;
                $producto->save();
            }

            // Eliminar detalles anteriores
            DetalleCompra::where('codCompra', $codCompra)->delete();

            // Calcular nuevo total
            $total = collect($request->productos)->sum(function($producto) {
                return $producto['cantidad'] * $producto['precio'];
            });

            // Actualizar compra
            $compra->update([
                'fechaCompra' => $request->fechaCompra,
                'total' => $total,
                'codUsuarioF' => $request->codUsuarioF
            ]);

            // Crear nuevos detalles
            foreach ($request->productos as $producto) {
                DetalleCompra::create([
                    'codCompra' => $compra->codCompra,
                    'codProducto' => $producto['codProducto'],
                    'cantidad' => $producto['cantidad'],
                    'subTotal' => $producto['cantidad'] * $producto['precio']
                ]);

                // Actualizar stock
                $productoModel = Producto::find($producto['codProducto']);
                $productoModel->stock += $producto['cantidad'];
                $productoModel->save();
            }

            DB::commit();

            return redirect()->route('compras.index')
                ->with('success', 'Compra actualizada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al actualizar la compra: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($codCompra)
    {
        try {
            DB::beginTransaction();

            $compra = Compra::findOrFail($codCompra);

            // Revertir stock antes de eliminar
            foreach ($compra->detalles as $detalle) {
                $producto = Producto::find($detalle->codProducto);
                if ($producto) {
                    $producto->stock -= $detalle->cantidad;
                    $producto->save();
                }
            }

            // Eliminar detalles primero
            DetalleCompra::where('codCompra', $codCompra)->delete();

            // Eliminar compra
            $compra->delete();

            DB::commit();

            return redirect()->route('compras.index')
                ->with('success', 'Compra eliminada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('compras.index')
                ->with('error', 'Error al eliminar la compra: ' . $e->getMessage());
        }
    }
}