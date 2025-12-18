<?php

namespace App\Http\Controllers;

use App\Models\Membresia;
use App\Models\Servicio;
use App\Models\Promocion;
use App\Models\User;
use App\Models\Pago;
use App\Models\PrecioServicio;
use App\Models\DetalleMembresia;
use App\Models\DetalleMembresiaPromo;
use App\Models\MembresiaInvolucrado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Inertia\Inertia;

class MembresiaController extends Controller
{
  public function index(Request $request)
    {
        try {
            $filters = $request->only(['search']);
            
            $membresias = Membresia::with([
                'usuarios',
                'pago',
                'detalleMembresias.servicio',
                'detalleMembresiaPromos.promocion',
                'servicios'
            ])
            ->withCount([
                'usuarios',
                'detalleMembresias as servicios_count',
                'detalleMembresiaPromos as promociones_count'
            ])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('codMembresia', 'LIKE', "%{$search}%")
                      ->orWhere('descripcion', 'LIKE', "%{$search}%")
                      ->orWhere('costoTotal', 'LIKE', "%{$search}%")
                      ->orWhereHas('detalleMembresias.servicio', function ($q) use ($search) {
                          $q->where('nombre', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('detalleMembresiaPromos.promocion', function ($q) use ($search) {
                          $q->where('nombre', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('usuarios', function ($q) use ($search) {
                          $q->where('nombre', 'LIKE', "%{$search}%")
                            ->orWhere('apellidoPaterno', 'LIKE', "%{$search}%")
                            ->orWhere('email', 'LIKE', "%{$search}%");
                      });
                });
            })
            ->orderBy('codMembresia', 'desc')
            ->paginate(5)
            ->withQueryString();

            return Inertia::render('Membresia/Index', [
                'membresias' => $membresias,
                'filters' => $filters
            ]);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar la lista de membresías: ' . $e->getMessage());
        }
    }
public function create()
{
    try {
        $usuarios = User::where('activo', true)
            ->where('codTipoUsuarioF', 1) 
            ->select('codigo', 'nombre', 'apellidoPaterno', 'apellidoMaterno', 'email', 'codTipoUsuarioF')
            ->get();

        // Obtener servicios activos con sus precios - SOLO LOS QUE TIENEN PRECIOS
        $servicios = Servicio::where('estado', true)
            ->with(['precioServicios' => function($query) {
                $query->where('estado', true);
            }])
            ->select('codServicio', 'nombre', 'descripcion')
            ->get()
            ->map(function($servicio) {
                return [
                    'codServicio' => $servicio->codServicio,
                    'nombre' => $servicio->nombre,
                    'descripcion' => $servicio->descripcion,
                    'precios' => $servicio->precioServicios->map(function($precio) {
                        return [
                            'codPrecioServicio' => $precio->codPrecioServicio,
                            'tipo' => $precio->tipo,
                            'precio' => $precio->precio,
                            'precioFormateado' => 'Bs. ' . number_format($precio->precio, 2)
                        ];
                    })
                ];
            })
            ->filter(function($servicio) {
                // Filtrar solo servicios que tienen precios activos
                return $servicio['precios']->count() > 0;
            })
            ->values(); // Reindexar el array

        // Obtener promociones activas
        $promociones = Promocion::where('activo', true)
            ->with(['servicios'])
            ->select('codPromocion', 'nombre', 'descripcion', 'duracionMeses', 'porcentajeDescuento', 'precioTotal')
            ->get()
            ->map(function($promocion) {
                return [
                    'codPromocion' => $promocion->codPromocion,
                    'nombre' => $promocion->nombre,
                    'descripcion' => $promocion->descripcion,
                    'duracionMeses' => $promocion->duracionMeses,
                    'porcentajeDescuento' => $promocion->porcentajeDescuento,
                    'precioTotal' => $promocion->precioTotal,
                    'precioTotalFormateado' => $promocion->getPrecioTotalFormateadoAttribute(),
                    'servicios' => $promocion->servicios->map(function($servicio) {
                        return [
                            'codServicio' => $servicio->codServicio,
                            'nombre' => $servicio->nombre
                        ];
                    })
                ];
            });

        return Inertia::render('Membresia/Create', [
            'usuarios' => $usuarios,
            'servicios' => $servicios,
            'promociones' => $promociones
        ]);
        
    } catch (\Exception $e) {
        return redirect()->route('membresias.index')
            ->with('error', 'Error al cargar el formulario de membresía: ' . $e->getMessage());
    }
}

   public function store(Request $request)
{
    try {
        DB::beginTransaction();
        
        $validated = $request->validate([
            'descripcion' => 'required|string|max:255',
            'servicios' => 'sometimes|array',
            'servicios.*.codServicio' => 'required_with:servicios|exists:Servicio,codServicio',
            'servicios.*.codPrecioServicio' => 'required_with:servicios|exists:PrecioServicio,codPrecioServicio',
            'servicios.*.tipo' => 'required_with:servicios|string|max:255',
            'servicios.*.cantidad' => 'required_with:servicios|integer|min:1',
            'servicios.*.subTotal' => 'required_with:servicios|numeric|min:0',
            'servicios.*.fechaInicio' => 'required_with:servicios|date',
            'promociones' => 'sometimes|array',
            'promociones.*.codPromocion' => 'required_with:promociones|exists:Promocion,codPromocion',
            'promociones.*.subTotal' => 'required_with:promociones|numeric|min:0',
            'promociones.*.fechaInicio' => 'required_with:promociones|date',
            'codClienteF' => 'required|exists:users,codigo'
        ]);
        $cantidadServicios = collect($validated['servicios'] ?? [])->sum('cantidad');        
        $totalServicios = collect($validated['servicios'] ?? [])->sum('subTotal');
        $totalPromociones = collect($validated['promociones'] ?? [])->sum('subTotal');
        if ($totalPromociones == 0) {
            $costoTotal = $totalServicios;
        }else {
            $costoTotal = $totalPromociones * $cantidadServicios;
        }        


        $fechaActual = Carbon::now('America/La_Paz');
        

        $pago = Pago::create([
            'monto' => $costoTotal,
            'fechaPago' => $fechaActual,
            'metodoPago' => 'Efectivo', 
            'concepto' => 'Pago de membresía: ' . $validated['descripcion'],
            'pagado' => true
        ]);


        $membresia = Membresia::create([
            'descripcion' => $validated['descripcion'],
            'costoTotal' => $costoTotal,
            'fechaRegistro' => $fechaActual,
            'codPagoF' => $pago->codPago
        ]);

        foreach ($validated['servicios'] ?? [] as $servicio) {
            $precioServicio = PrecioServicio::find($servicio['codPrecioServicio']);
            
            // **CORRECCIÓN: Parsear fecha con zona horaria de Bolivia**
            $fechaInicio = Carbon::parse($servicio['fechaInicio'], 'America/La_Paz');
            $fechaFin = $this->calcularFechaFin($fechaInicio, $precioServicio->tipo, $servicio['cantidad']);

            // Debug temporal para servicios
            logger('Servicio - Fecha inicio: ' . $fechaInicio->format('Y-m-d H:i:s'));
            logger('Servicio - Fecha fin: ' . $fechaFin->format('Y-m-d H:i:s'));

            DetalleMembresia::create([
                'codMembresia' => $membresia->codMembresia,
                'codServicio' => $servicio['codServicio'],
                'tipo' => $precioServicio->tipo,
                'cantidad' => $servicio['cantidad'],
                'subTotal' => $servicio['subTotal'],
                'fechaInicio' => $fechaInicio,
                'fechaFin' => $fechaFin
            ]);
        }

        foreach ($validated['promociones'] ?? [] as $promocion) {
            $promocionModel = Promocion::find($promocion['codPromocion']);
            
            $fechaInicio = Carbon::parse($promocion['fechaInicio'], 'America/La_Paz');
            $fechaFin = $fechaInicio->copy()->addMonth();

            logger('Promoción - Fecha inicio: ' . $fechaInicio->format('Y-m-d H:i:s'));
            logger('Promoción - Fecha fin: ' . $fechaFin->format('Y-m-d H:i:s'));

            DetalleMembresiaPromo::create([
                'codMembresia' => $membresia->codMembresia,
                'codPromocion' => $promocion['codPromocion'],
                'subTotal' => $promocion['subTotal'],
                'fechaInicio' => $fechaInicio,
                'fechaFin' => $fechaFin
            ]);
        }


        MembresiaInvolucrado::create([
            'codMembresia' => $membresia->codMembresia,
            'codigo' => $validated['codClienteF']
        ]);
        MembresiaInvolucrado::create([
                'codMembresia' => $membresia->codMembresia,
                'codigo' => auth()->id(),
            ]);

        DB::commit();

        // Debug final
        logger('Membresía creada exitosamente - ID: ' . $membresia->codMembresia);
        logger('=== FIN REGISTRO ===');

        return redirect()->route('membresias.index')
            ->with('success', 'Membresía registrada exitosamente.');

    } catch (\Illuminate\Validation\ValidationException $e) {
        DB::rollBack();
        
        // Log de error de validación
        logger('ERROR VALIDACIÓN: ' . $e->getMessage());
        
        throw $e;
    } catch (\Exception $e) {
        DB::rollBack();
        
        // Log de error general
        logger('ERROR GENERAL: ' . $e->getMessage());
        logger('File: ' . $e->getFile());
        logger('Line: ' . $e->getLine());
        
        return redirect()->back()
            ->with('error', 'Error al registrar la membresía: ' . $e->getMessage())
            ->withInput();
    }
}

   public function show($codMembresia)
{
    try {
        $membresia = Membresia::with([
            'pago',
            'detalleMembresias.servicio', 
            'detalleMembresiaPromos.promocion',
            'membresiaInvolucrados.usuario'
        ])->findOrFail($codMembresia);

        $membresiaData = [
            'codMembresia' => $membresia->codMembresia,
            'descripcion' => $membresia->descripcion,
            'costoTotal' => $membresia->costoTotal,
            'fechaRegistro' => $membresia->fechaRegistro,
            'pago' => $membresia->pago ? [
                'pagado' => $membresia->pago->pagado,
                'fecha_pago' => $membresia->pago->fechaPago,
                'metodo_pago' => $membresia->pago->metodoPago,
                'monto' => $membresia->pago->monto
            ] : null,
            'detalle_membresias' => $membresia->detalleMembresias->map(function($detalle) {
                return [
                    'tipo' => $detalle->tipo,
                    'cantidad' => $detalle->cantidad,
                    'sub_total' => $detalle->subTotal,
                    'fecha_inicio' => $detalle->fechaInicio,
                    'fecha_fin' => $detalle->fechaFin,
                    'servicio' => $detalle->servicio ? [
                        'codServicio' => $detalle->servicio->codServicio,
                        'nombre' => $detalle->servicio->nombre
                    ] : null
                ];
            }),
            'detalle_membresia_promos' => $membresia->detalleMembresiaPromos->map(function($detalle) {
                return [
                    'sub_total' => $detalle->subTotal,
                    'fecha_inicio' => $detalle->fechaInicio,
                    'fecha_fin' => $detalle->fechaFin,
                    'promocion' => $detalle->promocion ? [
                        'codPromocion' => $detalle->promocion->codPromocion,
                        'nombre' => $detalle->promocion->nombre,
                        'porcentaje_descuento' => $detalle->promocion->porcentajeDescuento,
                        'precio_total' => $detalle->promocion->precioTotal
                    ] : null
                ];
            }),
            'usuarios' => $membresia->membresiaInvolucrados->map(function($involucrado) {
                return $involucrado->usuario ? [
                    'codigo' => $involucrado->usuario->codigo,
                    'nombre' => $involucrado->usuario->nombre,
                    'apellidoPaterno' => $involucrado->usuario->apellidoPaterno,
                    'apellidoMaterno' => $involucrado->usuario->apellidoMaterno,
                    'email' => $involucrado->usuario->email
                ] : null;
            })->filter()
        ];

        return Inertia::render('Membresia/Show', [
            'membresia' => $membresiaData
        ]);
        
    } catch (\Exception $e) {
        return redirect()->route('membresias.index')
            ->with('error', 'Membresía no encontrada.');
    }
}
    public function destroy($codMembresia)
    {
        try {
            DB::beginTransaction();

            $membresia = Membresia::findOrFail($codMembresia);
            
            if (!$membresia) {
                return redirect()->route('membresias.index')
                    ->with('error', 'La membresía no existe.');
            }

            // Eliminar registros relacionados
            DetalleMembresia::where('codMembresia', $membresia->codMembresia)->delete();
            DetalleMembresiaPromo::where('codMembresia', $membresia->codMembresia)->delete();
            MembresiaInvolucrado::where('codMembresia', $membresia->codMembresia)->delete();
            
            // Eliminar el pago asociado
            if ($membresia->pago) {
                $membresia->pago->delete();
            }
            
            // Eliminar la membresía
            $membresia->delete();

            DB::commit();

            return redirect()->route('membresias.index')
                ->with('success', 'Membresía eliminada exitosamente.');

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            
            if ($e->getCode() == 23000) {
                return redirect()->route('membresias.index')
                    ->with('error', 'No se puede eliminar la membresía porque tiene relaciones con otros registros en el sistema.');
            }
            
            return redirect()->route('membresias.index')
                ->with('error', 'Error de base de datos al eliminar la membresía: ' . $e->getMessage());
                
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            return redirect()->route('membresias.index')
                ->with('error', 'La membresía no fue encontrada.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('membresias.index')
                ->with('error', 'Error al eliminar la membresía: ' . $e->getMessage());
        }
    }

    public function indexCliente()
    {
        $membresias = Membresia::with(['servicios'])
            ->orderBy('costoTotal', 'asc')
            ->get()
            ->map(function ($membresia) {
                return [
                    'codMembresia' => $membresia->codMembresia,
                    'descripcion' => $membresia->descripcion,
                    'costoTotal' => $membresia->costoTotal,
                    'costoTotalFormateado' => number_format($membresia->costoTotal, 2),
                    'servicios' => $membresia->servicios->map(function ($servicio) {
                        return [
                            'codServicio' => $servicio->codServicio,
                            'nombre' => $servicio->nombre,
                            'descripcion' => $servicio->descripcion
                        ];
                    }),
                    'cantidadServicios' => $membresia->servicios->count()
                ];
            });

        return Inertia::render('Membresia/Cliente', [
            'membresias' => $membresias,
            'meta' => [
                'title' => 'Membresías - GYM TEAM ESPARTANOS',
                'description' => 'Descubre nuestras membresías premium con acceso a todos los servicios del gimnasio.'
            ]
        ]);
    }

    public function showCliente($id)
    {
        $membresia = Membresia::with(['servicios'])
            ->findOrFail($id);

        $membresiasRelacionadas = Membresia::with(['servicios'])
            ->where('codMembresia', '!=', $membresia->codMembresia)
            ->orderBy('costoTotal', 'asc')
            ->limit(3)
            ->get();

        return Inertia::render('Membresia/ShowCliente', [
            'membresia' => [
                'codMembresia' => $membresia->codMembresia,
                'descripcion' => $membresia->descripcion,
                'costoTotal' => $membresia->costoTotal,
                'costoTotalFormateado' => number_format($membresia->costoTotal, 2),
                'servicios' => $membresia->servicios->map(function ($servicio) {
                    return [
                        'codServicio' => $servicio->codServicio,
                        'nombre' => $servicio->nombre,
                        'descripcion' => $servicio->descripcion
                    ];
                }),
                'cantidadServicios' => $membresia->servicios->count()
            ],
            'membresiasRelacionadas' => $membresiasRelacionadas,
            'meta' => [
                'title' => $membresia->descripcion . ' - GYM TEAM ESPARTANOS',
                'description' => 'Descripción de la membresía ' . $membresia->descripcion
            ]
        ]);
    }

    public function filtrar()
    {
        $query = Membresia::with(['servicios']);

        if (request()->has('precio_min')) {
            $query->where('costoTotal', '>=', request('precio_min'));
        }

        if (request()->has('precio_max')) {
            $query->where('costoTotal', '<=', request('precio_max'));
        }

        if (request()->has('servicios') && is_array(request('servicios'))) {
            $servicios = request('servicios');
            $query->whereHas('servicios', function ($q) use ($servicios) {
                $q->whereIn('codServicio', $servicios);
            });
        }

        $orden = request('orden', 'precio_asc');
        switch ($orden) {
            case 'precio_desc':
                $query->orderBy('costoTotal', 'desc');
                break;
            case 'servicios_desc':
                $query->withCount('servicios')->orderBy('servicios_count', 'desc');
                break;
            case 'precio_asc':
            default:
                $query->orderBy('costoTotal', 'asc');
                break;
        }

        $membresias = $query->get()->map(function ($membresia) {
            return [
                'codMembresia' => $membresia->codMembresia,
                'descripcion' => $membresia->descripcion,
                'costoTotal' => $membresia->costoTotal,
                'costoTotalFormateado' => number_format($membresia->costoTotal, 2),
                'servicios' => $membresia->servicios->map(function ($servicio) {
                    return [
                        'codServicio' => $servicio->codServicio,
                        'nombre' => $servicio->nombre,
                        'descripcion' => $servicio->descripcion
                    ];
                }),
                'cantidadServicios' => $membresia->servicios->count()
            ];
        });

        return response()->json([
            'membresias' => $membresias,
            'total' => $membresias->count()
        ]);
    }
   private function calcularFechaFin(Carbon $fechaInicio, string $tipo, int $cantidad): Carbon
{
    return match($tipo) {
        'Diario' => $fechaInicio->copy()->addDays($cantidad),
        'Mensual' => $fechaInicio->copy()->addMonths($cantidad),
        'Trimestral' => $fechaInicio->copy()->addMonths($cantidad * 3),
        'Anual' => $fechaInicio->copy()->addYears($cantidad),
        default => $fechaInicio->copy()->addDays($cantidad)
    };
}
    public function getPreciosServicio($codServicio)
    {
        try {
            $precios = PrecioServicio::where('codServicioF', $codServicio)
                ->where('estado', true)
                ->get()
                ->map(function($precio) {
                    return [
                        'codPrecioServicio' => $precio->codPrecioServicio,
                        'tipo' => $precio->tipo,
                        'precio' => $precio->precio,
                        'precioFormateado' => 'Bs. ' . number_format($precio->precio, 2)
                    ];
                });

            return response()->json($precios);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al obtener precios'], 500);
        }
    }
    public function misMembresias()
{
    try {
        $usuarioId = auth()->id();
        
        $membresias = Membresia::with([
            'pago',
            'detalleMembresias.servicio',
            'detalleMembresiaPromos.promocion.servicios',
            'membresiaInvolucrados.usuario'
        ])
        ->whereHas('membresiaInvolucrados', function($query) use ($usuarioId) {
            $query->where('codigo', $usuarioId);
        })
        ->orderBy('fechaRegistro', 'desc')
        ->get()
        ->map(function($membresia) {
            return [
                'codMembresia' => $membresia->codMembresia,
                'descripcion' => $membresia->descripcion,
                'costoTotal' => $membresia->costoTotal,
                'costoTotalFormateado' => 'Bs. ' . number_format($membresia->costoTotal, 2),
                'fechaRegistro' => $membresia->fechaRegistro->format('d/m/Y'),
                'estado' => $this->determinarEstadoMembresia($membresia),
                'pago' => $membresia->pago ? [
                    'metodoPago' => $membresia->pago->metodoPago,
                    'fechaPago' => $membresia->pago->fechaPago->format('d/m/Y'),
                    'pagado' => $membresia->pago->pagado
                ] : null,
                'servicios' => $membresia->detalleMembresias->map(function($detalle) {
                    $diasRestantes = now()->diffInDays($detalle->fechaFin, false);
                    return [
                        'nombre' => $detalle->servicio ? $detalle->servicio->nombre : 'Servicio no disponible',
                        'tipo' => $detalle->tipo,
                        'subTotal' => 'Bs. ' . number_format($detalle->subTotal, 2),
                        'fechaInicio' => $detalle->fechaInicio->format('d/m/Y'),
                        'fechaFin' => $detalle->fechaFin->format('d/m/Y'),
                        'diasRestantes' => $diasRestantes > 0 ? (int)$diasRestantes : 0
                    ];
                }),
                'promociones' => $membresia->detalleMembresiaPromos->map(function($detalle) {
                    $diasRestantes = now()->diffInDays($detalle->fechaFin, false);
                    return [
                        'nombre' => $detalle->promocion ? $detalle->promocion->nombre : 'Promoción no disponible',
                        'descripcion' => $detalle->promocion ? $detalle->promocion->descripcion : '',
                        'subTotal' => 'Bs. ' . number_format($detalle->subTotal, 2),
                        'fechaInicio' => $detalle->fechaInicio->format('d/m/Y'),
                        'fechaFin' => $detalle->fechaFin->format('d/m/Y'),
                        'diasRestantes' => $diasRestantes > 0 ? (int)$diasRestantes : 0,
                        'servicios' => $detalle->promocion ? $detalle->promocion->servicios->map(function($servicio) {
                            return [
                                'nombre' => $servicio->nombre,
                                'descripcion' => $servicio->descripcion
                            ];
                        }) : []
                    ];
                }),
                'totalServicios' => $membresia->detalleMembresias->count(),
                'totalPromociones' => $membresia->detalleMembresiaPromos->count()
            ];
        });

        return Inertia::render('VentaCliente/Membresia', [
            'membresias' => $membresias,
            'totalMembresias' => $membresias->count(),
            'membresiasActivas' => $membresias->where('estado', 'Activa')->count(),
            'membresiasExpiradas' => $membresias->where('estado', 'Expirada')->count()
        ]);
        
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error al cargar tus membresías: ' . $e->getMessage());
    }
}

private function determinarEstadoMembresia($membresia)
{
    $hoy = now();
    
    // Verificar servicios activos
    $serviciosActivos = $membresia->detalleMembresias->filter(function($detalle) use ($hoy) {
        return $hoy->between($detalle->fechaInicio, $detalle->fechaFin);
    })->count();
    
    // Verificar promociones activas
    $promocionesActivas = $membresia->detalleMembresiaPromos->filter(function($detalle) use ($hoy) {
        return $hoy->between($detalle->fechaInicio, $detalle->fechaFin);
    })->count();
    
    return ($serviciosActivos > 0 || $promocionesActivas > 0) ? 'Activa' : 'Expirada';
}
}