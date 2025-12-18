<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Pago;
use App\Models\User;
use App\Models\Producto;
use Illuminate\Support\Facades\Log;
use App\Models\DetalleVenta;
use App\Models\Categoria;
use App\Models\InvolucradoVenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        try {
            $filters = $request->only(['search']);
            
            $ventas = Venta::with(['pago', 'usuariosInvolucrados', 'detalles'])
                ->withCount('detalles')
                ->when($filters['search'] ?? null, function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('codVenta', 'LIKE', "%{$search}%")
                          ->orWhere('fechaVenta', 'LIKE', "%{$search}%")
                          ->orWhere('total', 'LIKE', "%{$search}%")
                          ->orWhereHas('pago', function ($q) use ($search) {
                              $q->where('metodoPago', 'LIKE', "%{$search}%");
                          })
                          ->orWhereHas('usuariosInvolucrados', function ($q) use ($search) {
                              $q->where('nombre', 'LIKE', "%{$search}%")
                                ->orWhere('apellidoPaterno', 'LIKE', "%{$search}%")
                                ->orWhere('email', 'LIKE', "%{$search}%");
                          });
                    });
                })
                ->orderBy('fechaVenta', 'desc')
                ->orderBy('codVenta', 'desc')
                ->paginate(5)
                ->withQueryString();

            return Inertia::render('Venta/Index', [
                'ventas' => $ventas,
                'filters' => $filters
            ]);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar la lista de ventas: ' . $e->getMessage());
        }
    }

    public function create()
    {
        try {
            $usuarios = User::where('activo', true)
                ->where('codTipoUsuarioF', 1) 
                ->select('codigo', 'nombre', 'apellidoPaterno', 'apellidoMaterno', 'email', 'codTipoUsuarioF')
                ->get();

            $productos = Producto::where('stock', '>', 0)
                ->select('codProducto', 'nombre', 'precio', 'stock', 'descripcion', 'imagenProducto')
                ->get();

            return Inertia::render('Venta/Create', [
                'usuarios' => $usuarios,
                'productos' => $productos,
                'metodosPago' => [
                    ['metodoPago' => 'EFECTIVO'],
                    ['metodoPago' => 'QR'],]
            ]);
            
        } catch (\Exception $e) {
            return redirect()->route('ventas.index')
                ->with('error', 'Error al cargar el formulario de venta: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $validated = $request->validate([
                'fechaVenta' => 'required|date',
                'codPagoF' => 'required|string|in:EFECTIVO,QR',
                'codClienteF' => 'required|exists:users,codigo',
                'productos' => 'required|array|min:1',
                'productos.*.codProducto' => 'required|exists:Producto,codProducto',
                'productos.*.cantidad' => 'required|integer|min:1',
                'productos.*.precio' => 'required|numeric|min:0',
                'total' => 'required|numeric|min:0'
            ]);
            $pago = Pago::create([
                'monto' => $validated['total'],
                'fechaPago' => $validated['fechaVenta'],
                'metodoPago' => $validated['codPagoF'], 
                'concepto' => 'Venta de productos',
                'pagado' => false
            ]);

            $venta = Venta::create([
                'fechaVenta' => $validated['fechaVenta'],
                'total' => $validated['total'],
                'codPagoF' => $pago->codPago 
            ]);

            InvolucradoVenta::create([
                'codVenta' => $venta->codVenta,
                'codigo' => $validated['codClienteF'],
            ]);

            InvolucradoVenta::create([
                'codVenta' => $venta->codVenta,
                'codigo' => auth()->id(),
            ]);

            foreach ($validated['productos'] as $producto) {
                DetalleVenta::create([
                    'codVenta' => $venta->codVenta,
                    'codProducto' => $producto['codProducto'],
                    'cantidad' => $producto['cantidad'],
                    'subTotal' => $producto['cantidad'] * $producto['precio']
                ]);

                $productoModel = Producto::find($producto['codProducto']);
                $productoModel->decrement('stock', $producto['cantidad']);
            }

            DB::commit();

            return redirect()->route('ventas.index')
                ->with('success', 'Venta registrada exitosamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al registrar la venta: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($codVenta)
    {
        try {
            $venta = Venta::with([
                'pago',
                'usuariosInvolucrados',
                'detalles.producto'
            ])->findOrFail($codVenta);

            return Inertia::render('Venta/Show', [
                'venta' => $venta
            ]);
            
        } catch (\Exception $e) {
            return redirect()->route('ventas.index')
                ->with('error', 'Venta no encontrada.');
        }
    }

    public function edit($codVenta)
    {
        try {
            $venta = Venta::with([
                'pago',
                'usuariosInvolucrados',
                'detalles.producto' // Asegurar que carga el producto con cada detalle
            ])->findOrFail($codVenta);

            $usuarios = User::where('activo', true)
                ->where('codTipoUsuarioF', 1)
                ->select('codigo', 'nombre', 'apellidoPaterno', 'apellidoMaterno', 'email', 'codTipoUsuarioF')
                ->get();

            $productos = Producto::where('stock', '>', 0)
                ->orWhereIn('codProducto', $venta->detalles->pluck('codProducto'))
                ->select('codProducto', 'nombre', 'precio', 'stock', 'descripcion', 'imagenProducto as imagen')
                ->get();

            $metodosPago = [
                ['metodoPago' => 'EFECTIVO'],
                ['metodoPago' => 'QR']
            ];

            return Inertia::render('Venta/Edit', [
                'venta' => $venta,
                'usuarios' => $usuarios,
                'productos' => $productos,
                'metodosPago' => $metodosPago,
                'auth' => [
                    'user' => auth()->user()
                ]
            ]);
            
        } catch (\Exception $e) {
            return redirect()->route('ventas.index')
                ->with('error', 'Venta no encontrada: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $codVenta)
    {
        try {
            DB::beginTransaction();

            $venta = Venta::findOrFail($codVenta);

            $validated = $request->validate([
                'fechaVenta' => 'required|date',
                'codPagoF' => 'required|string|in:EFECTIVO,QR',
                'codClienteF' => 'required|exists:users,codigo',
                'productos' => 'required|array|min:1',
                'productos.*.codProducto' => 'required|exists:Producto,codProducto',
                'productos.*.cantidad' => 'required|integer|min:1',
                'productos.*.precio' => 'required|numeric|min:0',
                'total' => 'required|numeric|min:0'
            ]);

            $pago = Pago::findOrFail($venta->codPagoF);
            $pago->update([
                'monto' => $validated['total'],
                'fechaPago' => $validated['fechaVenta'],
                'metodoPago' => $validated['codPagoF'],
                'concepto' => 'Venta de productos (actualizada)',
                'pagado' => true
            ]);

            $venta->update([
                'fechaVenta' => $validated['fechaVenta'],
                'total' => $validated['total'],
                'codPagoF' => $pago->codPago
            ]);

            $detallesAnteriores = DetalleVenta::where('codVenta', $venta->codVenta)->get();
            foreach ($detallesAnteriores as $detalle) {
                $producto = Producto::find($detalle->codProducto);
                if ($producto) {
                    $producto->increment('stock', $detalle->cantidad);
                }
            }
            DetalleVenta::where('codVenta', $venta->codVenta)->delete();
            foreach ($validated['productos'] as $productoData) {
                DetalleVenta::create([
                    'codVenta' => $venta->codVenta,
                    'codProducto' => $productoData['codProducto'],
                    'cantidad' => $productoData['cantidad'],
                    'subTotal' => $productoData['cantidad'] * $productoData['precio']
                ]);
                $productoModel = Producto::find($productoData['codProducto']);
                $productoModel->decrement('stock', $productoData['cantidad']);
            }
            InvolucradoVenta::where('codVenta', $venta->codVenta)->delete();
            InvolucradoVenta::create([
                'codVenta' => $venta->codVenta,
                'codigo' => $validated['codClienteF'],
            ]);
            InvolucradoVenta::create([
                'codVenta' => $venta->codVenta,
                'codigo' => auth()->id(),
            ]);

            DB::commit();

            return redirect()->route('ventas.show')
                ->with('success', 'Venta actualizada exitosamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al actualizar la venta: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($codVenta)
    {
        try {
            DB::beginTransaction();

            $venta = Venta::findOrFail($codVenta);
            
            if (!$venta) {
                return redirect()->route('ventas.index')
                    ->with('error', 'La venta no existe.');
            }

            $detalles = DetalleVenta::where('codVenta', $venta->codVenta)->get();
            foreach ($detalles as $detalle) {
                $producto = Producto::find($detalle->codProducto);
                if ($producto) {
                    $producto->increment('stock', $detalle->cantidad);
                }
            }
            
            DetalleVenta::where('codVenta', $venta->codVenta)->delete();
            InvolucradoVenta::where('codVenta', $venta->codVenta)->delete();
            $venta->delete();

            DB::commit();

            return redirect()->route('ventas.index')
                ->with('success', 'Venta eliminada exitosamente.');

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            
            // Código de error para violación de integridad referencial
            if ($e->getCode() == 23000) {
                return redirect()->route('ventas.index')
                    ->with('error', 'No se puede eliminar la venta porque tiene relaciones con otros registros en el sistema.');
            }
            
            return redirect()->route('ventas.index')
                ->with('error', 'Error de base de datos al eliminar la venta: ' . $e->getMessage());
                
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            return redirect()->route('ventas.index')
                ->with('error', 'La venta no fue encontrada.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('ventas.index')
                ->with('error', 'Error al eliminar la venta: ' . $e->getMessage());
        }
    }









    
      public function indexCliente()
    {
        $productos = Producto::with('categoria')
            ->inStock()
            ->orderBy('nombre')
            ->get()
            ->map(function ($producto) {
                return [
                    'codProducto' => $producto->codProducto,
                    'nombre' => $producto->nombre,
                    'descripcion' => $producto->descripcion,
                    'precio' => $producto->precio,
                    'precioFormateado' => 'Bs ' . number_format($producto->precio, 2),
                    'stock' => $producto->stock,
                    'imagenProducto' => $producto->imagenProducto ? 
                        asset('storage/uploads/' . $producto->imagenProducto) : 
                        asset('images/placeholder-product.jpg'),
                    'codCategoriaF' => $producto->codCategoriaF,
                    'en_stock' => $producto->en_stock,
                    'categoria' => $producto->categoria ? [
                        'codCategoria' => $producto->categoria->codCategoria,
                        'nombre' => $producto->categoria->nombre
                    ] : null
                ];
            });

        $categorias = Categoria::whereHas('productos', function ($query) {
            $query->inStock();
        })
        ->withCount(['productos' => function ($query) {
            $query->inStock();
        }])
        ->get();

        return Inertia::render('VentaCliente/Cliente', [
            'productos' => $productos,
            'categorias' => $categorias,
            'meta' => [
                'title' => 'Tienda - GYM TEAM ESPARTANOS',
                'description' => 'Descubre nuestra selección premium de productos para gimnasio y suplementos deportivos.'
            ]
        ]);
    }
  public function detalleCompra(Request $request)
{
    try {
        // Solo QR y Tigo Money
        $metodosPago = [
            ['value' => 'QR', 'label' => 'QR Pago'],
            ['value' => 'EFECTIVO', 'label' => 'Efectivo'],
            ['value' => 'TIGO_MONEY', 'label' => 'Tigo Money']
        ];

        // Obtener el usuario autenticado
        $user = auth()->user();

        return Inertia::render('VentaCliente/Detalle', [
            'metodosPago' => $metodosPago,
            'fechaActual' => now()->format('d/m/Y'),
            'auth' => [
                'user' => $user ? [
                    'nombre' => $user->nombre,
                    'apellidoPaterno' => $user->apellidoPaterno,
                    'apellidoMaterno' => $user->apellidoMaterno,
                    'carnetIdentidad' => $user->carnetIdentidad,
                    'celular' => $user->celular,
                    'email' => $user->email
                ] : null
            ]
        ]);

    } catch (\Exception $e) {
        Log::error('Error en detalleCompra:', ['error' => $e->getMessage()]);
        return redirect()->route('cliente')
            ->with('error', 'Error al cargar el detalle de compra: ' . $e->getMessage());
    }
}
public function procesarCompra(Request $request)
{
    try {
        DB::beginTransaction();

        $validated = $request->validate([
            'productos' => 'required|array|min:1',
            'productos.*.codProducto' => 'required|exists:Producto,codProducto',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio' => 'required|numeric|min:0',
            'metodoPago' => 'required|string|in:EFECTIVO,QR',
            'total' => 'required|numeric|min:0'
        ]);

        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('error', 'Debes iniciar sesión para realizar una compra.');
        }

        $pago = Pago::create([
            'monto' => $validated['total'],
            'fechaPago' => now(),
            'metodoPago' => $validated['metodoPago'],
            'concepto' => 'Venta de productos - Cliente',
            'pagado' => true
        ]);

        $venta = Venta::create([
            'fechaVenta' => now(),
            'total' => $validated['total'],
            'codPagoF' => $pago->codPago
        ]);

        InvolucradoVenta::create([
            'codVenta' => $venta->codVenta,
            'codigo' => auth()->id(),
        ]);

        foreach ($validated['productos'] as $producto) {
            DetalleVenta::create([
                'codVenta' => $venta->codVenta,
                'codProducto' => $producto['codProducto'],
                'cantidad' => $producto['cantidad'],
                'subTotal' => $producto['cantidad'] * $producto['precio']
            ]);

            $productoModel = Producto::find($producto['codProducto']);
            if ($productoModel) {
                if ($productoModel->stock < $producto['cantidad']) {
                    throw new \Exception("Stock insuficiente para el producto: " . $productoModel->nombre);
                }
                $productoModel->decrement('stock', $producto['cantidad']);
            } else {
                throw new \Exception("Producto no encontrado: " . $producto['codProducto']);
            }
        }

        DB::commit();

        return redirect()->route('cliente')->with('success', '¡Compra realizada exitosamente!');

    } catch (\Illuminate\Validation\ValidationException $e) {
        DB::rollBack();
        return back()->withErrors($e->errors())->withInput();
        
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Error al procesar la compra: ' . $e->getMessage());
    }
}
    public function showCliente($id)
    {
        $producto = Producto::with('categoria')
            ->inStock()
            ->findOrFail($id);

        // Productos relacionados (misma categoría)
        $productosRelacionados = Producto::with('categoria')
            ->where('codCategoriaF', $producto->codCategoriaF)
            ->where('codProducto', '!=', $producto->codProducto)
            ->inStock()
            ->limit(4)
            ->get()
            ->map(function ($producto) {
                return [
                    'codProducto' => $producto->codProducto,
                    'nombre' => $producto->nombre,
                    'descripcion' => $producto->descripcion,
                    'precio' => $producto->precio,
                    'precioFormateado' => 'Bs ' . number_format($producto->precio, 2),
                    'stock' => $producto->stock,
                    'imagenProducto' => $producto->imagenProducto ? 
                        asset('storage/uploads/' . $producto->imagenProducto) : 
                        asset('images/placeholder-product.jpg'),
                    'codCategoriaF' => $producto->codCategoriaF,
                    'en_stock' => $producto->en_stock,
                    'categoria' => $producto->categoria ? [
                        'codCategoria' => $producto->categoria->codCategoria,
                        'nombre' => $producto->categoria->nombre
                    ] : null
                ];
            });

        return Inertia::render('VentaCliente/Show', [
            'producto' => [
                'codProducto' => $producto->codProducto,
                'nombre' => $producto->nombre,
                'descripcion' => $producto->descripcion,
                'precio' => $producto->precio,
                'precioFormateado' => 'Bs ' . number_format($producto->precio, 2),
                'stock' => $producto->stock,
                'imagenProducto' => $producto->imagenProducto ? 
                    asset('storage/uploads/' . $producto->imagenProducto) : 
                    asset('images/placeholder-product.jpg'),
                'codCategoriaF' => $producto->codCategoriaF,
                'en_stock' => $producto->en_stock,
                'categoria' => $producto->categoria ? [
                    'codCategoria' => $producto->categoria->codCategoria,
                    'nombre' => $producto->categoria->nombre
                ] : null
            ],
            'productosRelacionados' => $productosRelacionados,
            'meta' => [
                'title' => $producto->nombre . ' - GYM TEAM ESPARTANOS',
                'description' => $producto->descripcion
            ]
        ]);
    }

    public function filtrar()
    {
        $query = Producto::with('categoria')->inStock();

        // Filtros
        if (request()->has('categoria') && request('categoria') !== 'all') {
            $query->where('codCategoriaF', request('categoria'));
        }

        if (request()->has('busqueda')) {
            $busqueda = request('busqueda');
            $query->where(function ($q) use ($busqueda) {
                $q->where('nombre', 'like', "%{$busqueda}%")
                  ->orWhere('descripcion', 'like', "%{$busqueda}%");
            });
        }

        // Ordenamiento
        $orden = request('orden', 'nombre');
        switch ($orden) {
            case 'price_asc':
                $query->orderBy('precio', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('precio', 'desc');
                break;
            case 'name':
            default:
                $query->orderBy('nombre', 'asc');
                break;
        }

        $productos = $query->get()->map(function ($producto) {
            return [
                'codProducto' => $producto->codProducto,
                'nombre' => $producto->nombre,
                'descripcion' => $producto->descripcion,
                'precio' => $producto->precio,
                'precioFormateado' => 'Bs ' . number_format($producto->precio, 2),
                'stock' => $producto->stock,
                'imagenProducto' => $producto->imagenProducto ? 
                    asset('storage/uploads/' . $producto->imagenProducto) : 
                    asset('images/placeholder-product.jpg'),
                'codCategoriaF' => $producto->codCategoriaF,
                'en_stock' => $producto->en_stock,
                'categoria' => $producto->categoria ? [
                    'codCategoria' => $producto->categoria->codCategoria,
                    'nombre' => $producto->categoria->nombre
                ] : null
            ];
        });

        return response()->json([
            'productos' => $productos,
            'total' => $productos->count()
        ]);
    }

    public function porCategoria($categoriaId)
    {
        $categoria = Categoria::findOrFail($categoriaId);
        
        $productos = Producto::with('categoria')
            ->where('codCategoriaF', $categoriaId)
            ->inStock()
            ->orderBy('nombre')
            ->get()
            ->map(function ($producto) {
                return [
                    'codProducto' => $producto->codProducto,
                    'nombre' => $producto->nombre,
                    'descripcion' => $producto->descripcion,
                    'precio' => $producto->precio,
                    'precioFormateado' => 'Bs ' . number_format($producto->precio, 2),
                    'stock' => $producto->stock,
                    'imagenProducto' => $producto->imagenProducto ? 
                        asset('storage/uploads/' . $producto->imagenProducto) : 
                        asset('images/placeholder-product.jpg'),
                    'codCategoriaF' => $producto->codCategoriaF,
                    'en_stock' => $producto->en_stock,
                    'categoria' => $producto->categoria ? [
                        'codCategoria' => $producto->categoria->codCategoria,
                        'nombre' => $producto->categoria->nombre
                    ] : null
                ];
            });

        return Inertia::render('VentaCliente/Categoria', [
            'productos' => $productos,
            'categoria' => $categoria,
            'meta' => [
                'title' => $categoria->nombre . ' - GYM TEAM ESPARTANOS',
                'description' => 'Explora nuestra selección de ' . strtolower($categoria->nombre)
            ]
        ]);
    }

    public function buscar()
    {
        $busqueda = request('q');

        $productos = Producto::with('categoria')
            ->where(function ($query) use ($busqueda) {
                $query->where('nombre', 'like', "%{$busqueda}%")
                      ->orWhere('descripcion', 'like', "%{$busqueda}%");
            })
            ->inStock()
            ->orderBy('nombre')
            ->get()
            ->map(function ($producto) {
                return [
                    'codProducto' => $producto->codProducto,
                    'nombre' => $producto->nombre,
                    'descripcion' => $producto->descripcion,
                    'precio' => $producto->precio,
                    'precioFormateado' => 'Bs ' . number_format($producto->precio, 2),
                    'stock' => $producto->stock,
                    'imagenProducto' => $producto->imagenProducto ? 
                        asset('storage/uploads/' . $producto->imagenProducto) : 
                        asset('images/placeholder-product.jpg'),
                    'codCategoriaF' => $producto->codCategoriaF,
                    'en_stock' => $producto->en_stock,
                    'categoria' => $producto->categoria ? [
                        'codCategoria' => $producto->categoria->codCategoria,
                        'nombre' => $producto->categoria->nombre
                    ] : null
                ];
            });

        return Inertia::render('VentaCliente/Buscar', [
            'productos' => $productos,
            'busqueda' => $busqueda,
            'meta' => [
                'title' => 'Buscar: ' . $busqueda . ' - GYM TEAM ESPARTANOS',
                'description' => 'Resultados de búsqueda para: ' . $busqueda
            ]
        ]);
    }
    
}