<?php

namespace App\Http\Controllers;

use App\Models\Promocion;
use App\Models\Servicio;
use App\Models\PrecioServicio;
use App\Models\ServicioPromocion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Carbon\Carbon;

class PromocionController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Desactivar promociones expiradas automáticamente
            $this->desactivarPromocionesExpiradas();
            
            $filters = $request->only(['search']);
            
            $promociones = Promocion::with(['servicios' => function($query) {
                $query->withPivot('precioPromo');
            }])
                ->when($filters['search'] ?? null, function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('codPromocion', 'LIKE', "%{$search}%")
                          ->orWhere('nombre', 'LIKE', "%{$search}%")
                          ->orWhere('descripcion', 'LIKE', "%{$search}%")
                          ->orWhere('porcentajeDescuento', 'LIKE', "%{$search}%")
                          ->orWhere('precioTotal', 'LIKE', "%{$search}%");
                    });
                })
                ->orderBy('codPromocion', 'desc')
                ->paginate(5)
                ->withQueryString()
                ->through(function ($promocion) {
                    return [
                        'codPromocion' => $promocion->codPromocion,
                        'nombre' => $promocion->nombre,
                        'descripcion' => $promocion->descripcion,
                        'duracionMeses' => $promocion->duracionMeses,
                        'porcentajeDescuento' => $promocion->porcentajeDescuento,
                        'precioTotal' => $promocion->precioTotal,
                        'precioTotalFormateado' => $promocion->precio_total_formateado,
                        'precioConDescuento' => $promocion->precio_con_descuento,
                        'precioConDescuentoFormateado' => $promocion->precio_con_descuento_formateado,
                        'precioSinDescuento' => $promocion->precio_sin_descuento,
                        'precioSinDescuentoFormateado' => $promocion->precio_sin_descuento_formateado,
                        'ahorroTotal' => $promocion->ahorro_total,
                        'ahorroTotalFormateado' => $promocion->ahorro_total_formateado,
                        'descuentoFormateado' => $promocion->descuento_formateado,
                        'duracionFormateada' => $promocion->duracion_formateada,
                        'activo' => $promocion->activo,
                        'fechaInicio' => $promocion->fechaInicio,
                        'fechaFin' => $promocion->fechaFin,
                        'fechaInicioFormateada' => $promocion->fecha_inicio_formateada,
                        'fechaFinFormateada' => $promocion->fecha_fin_formateada,
                        'rangoFechas' => $promocion->rango_fechas,
                        'diasRestantes' => $promocion->dias_restantes,
                        'estaVigente' => $promocion->estaVigente(),
                        'estaExpirada' => $promocion->estaExpirada(),
                        'esFutura' => $promocion->esFutura(),
                        'servicios' => $promocion->servicios->map(function ($servicio) {
                            return [
                                'codServicio' => $servicio->codServicio,
                                'nombre' => $servicio->nombre,
                                'descripcion' => $servicio->descripcion,
                                'precioPromo' => $servicio->pivot->precioPromo,
                                'precioPromoFormateado' => 'Bs. ' . number_format($servicio->pivot->precioPromo, 2) // Cambiado a Bs.
                            ];
                        }),
                        'cantidadServicios' => $promocion->servicios->count(),
                        'estaActiva' => $promocion->estaActiva(),
                        'estaInactiva' => $promocion->estaInactiva(),
                        'puedeActivarManual' => $promocion->puedeActivarManualmente() // Nuevo campo
                    ];
                });

            return Inertia::render('Promocion/Index', [
                'promociones' => $promociones,
                'filters' => $filters
            ]);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar la lista de promociones: ' . $e->getMessage());
        }
    }

    public function create()
    {
        try {
            $servicios = Servicio::where('estado', true)
                ->with(['precioServicios' => function($query) {
                    $query->where('tipo', 'Mensual')
                          ->where('estado', true);
                }])
                ->get()
                ->map(function ($servicio) {
                    $precioMensual = $servicio->precioServicios->first();
                    return [
                        'codServicio' => $servicio->codServicio,
                        'nombre' => $servicio->nombre,
                        'descripcion' => $servicio->descripcion,
                        'precioMensual' => $precioMensual ? (float) $precioMensual->precio : 0,
                        'precioMensualFormateado' => $precioMensual ? 'Bs. ' . number_format($precioMensual->precio, 2, '.', '') : 'Bs. 0.00',
                        'estaActivo' => $servicio->estaActivo()
                    ];
                })
                ->filter(function ($servicio) {
                    return $servicio['precioMensual'] > 0;
                })
                ->values();

        return Inertia::render('Promocion/Create', [
            'servicios' => $servicios,
            'duraciones' => [
                ['value' => 1, 'label' => '1 mes'],
                ['value' => 3, 'label' => '3 meses'],
                ['value' => 6, 'label' => '6 meses'],
                ['value' => 12, 'label' => '1 año']
            ],
            'descuentos' => [
                ['value' => 5, 'label' => '5%'],
                ['value' => 10, 'label' => '10%'],
                ['value' => 15, 'label' => '15%'],
                ['value' => 20, 'label' => '20%'],
                ['value' => 25, 'label' => '25%'],
                ['value' => 30, 'label' => '30%'],
                ['value' => 40, 'label' => '40%'],
                ['value' => 50, 'label' => '50%']
            ],
            'fechaInicioDefault' => now()->toDateString() // Fecha por defecto
        ]);
        
        } catch (\Exception $e) {
            return redirect()->route('promocion.index')
                ->with('error', 'Error al cargar el formulario de promoción: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'descripcion' => 'required|string',
                'duracionMeses' => 'required|integer|min:1',
                'porcentajeDescuento' => 'required|integer|min:1|max:100',
                'servicios' => 'required|array|min:1',
                'servicios.*.codServicio' => 'required|exists:Servicio,codServicio', 
                'servicios.*.precioMensual' => 'required|numeric|min:0',
                'fechaInicio' => 'required|date'
            ]);

            $factorDescuento = 1 - ($validated['porcentajeDescuento'] / 100);
            $serviciosConPrecioPromo = [];
            $precioTotal = 0;

            foreach ($validated['servicios'] as $servicio) {
                $precioPromo = $servicio['precioMensual'] * $factorDescuento;
                $serviciosConPrecioPromo[$servicio['codServicio']] = ['precioPromo' => $precioPromo];
                $precioTotal += $precioPromo;
            }

            $fechaInicio = Carbon::parse($validated['fechaInicio']);
            $fechaFin = $fechaInicio->copy()->addMonths($validated['duracionMeses']); 

            $promocion = Promocion::create([
                'nombre' => $validated['nombre'],
                'descripcion' => $validated['descripcion'],
                'duracionMeses' => $validated['duracionMeses'],
                'porcentajeDescuento' => $validated['porcentajeDescuento'],
                'precioTotal' => $precioTotal,
                'activo' => true,
                'fechaInicio' => $fechaInicio,
                'fechaFin' => $fechaFin
            ]);

            $promocion->servicios()->sync($serviciosConPrecioPromo);

            DB::commit();

            return redirect()->route('promocion.index')
                ->with('success', 'Promoción creada exitosamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al crear la promoción: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($codPromocion)
    {
        try {
            $promocion = Promocion::with(['servicios' => function($query) {
                $query->withPivot('precioPromo');
            }])->findOrFail($codPromocion);

            $promocionData = [
                'codPromocion' => $promocion->codPromocion,
                'nombre' => $promocion->nombre,
                'descripcion' => $promocion->descripcion,
                'duracionMeses' => $promocion->duracionMeses,
                'porcentajeDescuento' => $promocion->porcentajeDescuento,
                'precioTotal' => $promocion->precioTotal,
                'precioTotalFormateado' => $promocion->precio_total_formateado,
                'precioConDescuento' => $promocion->precio_con_descuento,
                'precioConDescuentoFormateado' => $promocion->precio_con_descuento_formateado,
                'ahorroTotal' => $promocion->ahorro_total,
                'ahorroTotalFormateado' => $promocion->ahorro_total_formateado,
                'descuentoFormateado' => $promocion->descuento_formateado,
                'duracionFormateada' => $promocion->duracion_formateada,
                'activo' => $promocion->activo,
                'fechaInicio' => $promocion->fechaInicio,
                'fechaFin' => $promocion->fechaFin,
                'fechaInicioFormateada' => $promocion->fecha_inicio_formateada,
                'fechaFinFormateada' => $promocion->fecha_fin_formateada,
                'rangoFechas' => $promocion->rango_fechas,
                'diasRestantes' => $promocion->dias_restantes,
                'estaVigente' => $promocion->estaVigente(),
                'estaExpirada' => $promocion->estaExpirada(),
                'esFutura' => $promocion->esFutura(),
                'servicios' => $promocion->servicios->map(function ($servicio) {
                    return [
                        'codServicio' => $servicio->codServicio,
                        'nombre' => $servicio->nombre,
                        'descripcion' => $servicio->descripcion,
                        'precioPromo' => $servicio->pivot->precioPromo,
                        'precioPromoFormateado' => 'Bs. ' . number_format($servicio->pivot->precioPromo, 2)
                    ];
                }),
                'cantidadServicios' => $promocion->servicios->count(),
                'estaActiva' => $promocion->estaActiva(),
                'puedeActivarManual' => $promocion->puedeActivarManualmente()
            ];

            return Inertia::render('Promocion/Show', [
                'promocion' => $promocionData
            ]);
            
        } catch (\Exception $e) {
            return redirect()->route('promocion.index')
                ->with('error', 'Promoción no encontrada.');
        }
    }

    public function edit($codPromocion)
    {
        try {
            $promocion = Promocion::with(['servicios' => function($query) {
                $query->withPivot('precioPromo');
            }])->findOrFail($codPromocion);

            $serviciosDisponibles = Servicio::where('estado', true)
                ->with(['precioServicios' => function($query) {
                    $query->where('tipo', 'Mensual')
                          ->where('estado', true);
                }])
                ->get()
                ->map(function ($servicio) {
                    $precioMensual = $servicio->precioServicios->first();
                    return [
                        'codServicio' => $servicio->codServicio,
                        'nombre' => $servicio->nombre,
                        'descripcion' => $servicio->descripcion,
                        'precioMensual' => $precioMensual ? $precioMensual->precio : 0,
                        'precioMensualFormateado' => $precioMensual ? 'Bs. ' . number_format($precioMensual->precio, 2) : 'Bs. 0.00',
                        'estaActivo' => $servicio->estaActivo()
                    ];
                })
                ->filter(function ($servicio) {
                    return $servicio['precioMensual'] > 0;
                })
                ->values();

            $serviciosSeleccionados = $promocion->servicios->map(function ($servicio) use ($promocion) {
                return [
                    'codServicio' => $servicio->codServicio,
                    'nombre' => $servicio->nombre,
                    'descripcion' => $servicio->descripcion,
                    'precioMensual' => $servicio->pivot->precioPromo / (1 - ($promocion->porcentajeDescuento / 100)), // Calcular precio original
                    'precioPromo' => $servicio->pivot->precioPromo,
                    'precioMensualFormateado' => 'Bs. ' . number_format($servicio->pivot->precioPromo / (1 - ($promocion->porcentajeDescuento / 100)), 2),
                    'precioPromoFormateado' => 'Bs. ' . number_format($servicio->pivot->precioPromo, 2)
                ];
            });

            return Inertia::render('Promocion/Edit', [
                'promocion' => [
                    'codPromocion' => $promocion->codPromocion,
                    'nombre' => $promocion->nombre,
                    'descripcion' => $promocion->descripcion,
                    'duracionMeses' => $promocion->duracionMeses,
                    'porcentajeDescuento' => $promocion->porcentajeDescuento,
                    'precioTotal' => $promocion->precioTotal,
                    'activo' => $promocion->activo,
                    'fechaInicio' => $promocion->fechaInicio ? $promocion->fechaInicio->toDateString() : null,
                    'fechaFin' => $promocion->fechaFin ? $promocion->fechaFin->toDateString() : null,
                    'puedeActivarManual' => $promocion->puedeActivarManualmente()
                ],
                'serviciosDisponibles' => $serviciosDisponibles,
                'serviciosSeleccionados' => $serviciosSeleccionados,
                'duraciones' => [
                    ['value' => 1, 'label' => '1 mes'],
                    ['value' => 3, 'label' => '3 meses'],
                    ['value' => 6, 'label' => '6 meses'],
                    ['value' => 12, 'label' => '1 año']
                ],
                'descuentos' => [
                    ['value' => 5, 'label' => '5%'],
                    ['value' => 10, 'label' => '10%'],
                    ['value' => 15, 'label' => '15%'],
                    ['value' => 20, 'label' => '20%'],
                    ['value' => 25, 'label' => '25%'],
                    ['value' => 30, 'label' => '30%'],
                    ['value' => 40, 'label' => '40%'],
                    ['value' => 50, 'label' => '50%']
                ]
            ]);
            
        } catch (\Exception $e) {
            return redirect()->route('promocion.index')
                ->with('error', 'Promoción no encontrada: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $codPromocion)
    {
        try {
            DB::beginTransaction();

            $promocion = Promocion::findOrFail($codPromocion);

            $validated = $request->validate([
                'nombre' => 'required|string|max:255',
                'descripcion' => 'required|string',
                'duracionMeses' => 'required|integer|min:1',
                'porcentajeDescuento' => 'required|integer|min:1|max:100',
                'servicios' => 'required|array|min:1',
                'servicios.*.codServicio' => 'required|exists:Servicio,codServicio', 
                'servicios.*.precioMensual' => 'required|numeric|min:0',
                'activo' => 'required|boolean',
                'fechaInicio' => 'required|date'
            ]);

            // Verificar si se puede activar manualmente
            if ($validated['activo'] && !$promocion->puedeActivarManualmente()) {
                return redirect()->back()
                    ->with('error', 'No se puede activar manualmente una promoción que ha expirado.')
                    ->withInput();
            }

            $factorDescuento = 1 - ($validated['porcentajeDescuento'] / 100);
            $serviciosConPrecioPromo = [];
            $precioTotal = 0;

            foreach ($validated['servicios'] as $servicio) {
                $precioPromo = $servicio['precioMensual'] * $factorDescuento;
                $serviciosConPrecioPromo[$servicio['codServicio']] = ['precioPromo' => $precioPromo];
                $precioTotal += $precioPromo;
            }

            // Calcular nueva fecha fin
            $fechaInicio = Carbon::parse($validated['fechaInicio']);
            $fechaFin = $fechaInicio->copy()->addMonths($validated['duracionMeses']);

            $promocion->update([
                'nombre' => $validated['nombre'],
                'descripcion' => $validated['descripcion'],
                'duracionMeses' => $validated['duracionMeses'],
                'porcentajeDescuento' => $validated['porcentajeDescuento'],
                'precioTotal' => $precioTotal,
                'activo' => $validated['activo'],
                'fechaInicio' => $fechaInicio,
                'fechaFin' => $fechaFin
            ]);

            $promocion->servicios()->sync($serviciosConPrecioPromo);

            DB::commit();

            return redirect()->route('promocion.index')
                ->with('success', 'Promoción actualizada exitosamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al actualizar la promoción: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($codPromocion)
    {
        try {
            DB::beginTransaction();

            $promocion = Promocion::findOrFail($codPromocion);
            
            if (!$promocion) {
                return redirect()->route('promocion.index')
                    ->with('error', 'La promoción no existe.');
            }

            $promocion->servicios()->detach();
            $promocion->delete();

            DB::commit();

            return redirect()->route('promocion.index')
                ->with('success', 'Promoción eliminada exitosamente.');

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            
            if ($e->getCode() == 23000) {
                return redirect()->route('promocion.index')
                    ->with('error', 'No se puede eliminar la promoción porque tiene relaciones con otros registros en el sistema.');
            }
            
            return redirect()->route('promocion.index')
                ->with('error', 'Error de base de datos al eliminar la promoción: ' . $e->getMessage());
                
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            return redirect()->route('promocion.index')
                ->with('error', 'La promoción no fue encontrada.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('promocion.index')
                ->with('error', 'Error al eliminar la promoción: ' . $e->getMessage());
        }
    }

    public function toggleStatus($codPromocion)
    {
        try {
            $promocion = Promocion::findOrFail($codPromocion);
            
            // Verificar si se puede cambiar el estado manualmente
            if (!$promocion->puedeActivarManualmente() && $promocion->activo) {
                return redirect()->route('promocion.index')
                    ->with('error', 'No se puede desactivar manualmente una promoción expirada. Se desactiva automáticamente.');
            }

            if (!$promocion->puedeActivarManualmente() && !$promocion->activo) {
                return redirect()->route('promocion.index')
                    ->with('error', 'No se puede activar manualmente una promoción expirada.');
            }
            
            if ($promocion->activo) {
                $promocion->desactivar();
                $message = 'Promoción desactivada exitosamente.';
            } else {
                $promocion->activar();
                $message = 'Promoción activada exitosamente.';
            }

            return redirect()->route('promocion.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->route('promocion.index')
                ->with('error', 'Error al cambiar el estado de la promoción: ' . $e->getMessage());
        }
    }

    public function buscarServicios(Request $request)
    {
        try {
            $search = $request->get('search', '');
            
            $servicios = Servicio::where('estado', true)
                ->where(function($query) use ($search) {
                    $query->where('nombre', 'LIKE', "%{$search}%")
                          ->orWhere('descripcion', 'LIKE', "%{$search}%");
                })
                ->with(['precioServicios' => function($query) {
                    $query->where('tipo', 'Mensual')
                          ->where('estado', true);
                }])
                ->get()
                ->map(function ($servicio) {
                    $precioMensual = $servicio->precioServicios->first();
                    return [
                        'codServicio' => $servicio->codServicio,
                        'nombre' => $servicio->nombre,
                        'descripcion' => $servicio->descripcion,
                        'precioMensual' => $precioMensual ? $precioMensual->precio : 0,
                        'precioMensualFormateado' => $precioMensual ? 'Bs. ' . number_format($precioMensual->precio, 2) : 'Bs. 0.00',
                        'estaActivo' => $servicio->estaActivo()
                    ];
                })
                ->filter(function ($servicio) {
                    return $servicio['precioMensual'] > 0;
                })
                ->values();

            return response()->json([
                'servicios' => $servicios
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al buscar servicios: ' . $e->getMessage()
            ], 500);
        }
    }

    public function calcularPrecios(Request $request)
    {
        try {
            $validated = $request->validate([
                'servicios' => 'required|array|min:1',
                'servicios.*.codServicio' => 'required|exists:Servicio,codServicio', 
                'servicios.*.precioMensual' => 'required|numeric|min:0',
                'porcentajeDescuento' => 'required|integer|min:1|max:100'
            ]);

            $factorDescuento = 1 - ($validated['porcentajeDescuento'] / 100);
            $serviciosConPrecioPromo = [];
            $precioTotal = 0;

            foreach ($validated['servicios'] as $servicio) {
                $precioPromo = $servicio['precioMensual'] * $factorDescuento;
                $serviciosConPrecioPromo[] = [
                    'codServicio' => $servicio['codServicio'],
                    'precioMensual' => $servicio['precioMensual'],
                    'precioPromo' => $precioPromo,
                    'precioMensualFormateado' => 'Bs. ' . number_format($servicio['precioMensual'], 2),
                    'precioPromoFormateado' => 'Bs. ' . number_format($precioPromo, 2)
                ];
                $precioTotal += $precioPromo;
            }

            return response()->json([
                'servicios' => $serviciosConPrecioPromo,
                'precioTotal' => $precioTotal,
                'precioTotalFormateado' => 'Bs. ' . number_format($precioTotal, 2),
                'ahorroTotal' => array_sum(array_column($validated['servicios'], 'precioMensual')) - $precioTotal,
                'ahorroTotalFormateado' => 'Bs. ' . number_format(array_sum(array_column($validated['servicios'], 'precioMensual')) - $precioTotal, 2)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al calcular precios: ' . $e->getMessage()
            ], 500);
        }
    }

    public function calcularFechaFin(Request $request)
    {
        try {
            $validated = $request->validate([
                'fechaInicio' => 'required|date',
                'duracionMeses' => 'required|integer|min:1'
            ]);

            $fechaInicio = Carbon::parse($validated['fechaInicio']);
            $fechaFin = $fechaInicio->copy()->addMonths($validated['duracionMeses']);

            return response()->json([
                'fechaFin' => $fechaFin->toDateString(),
                'fechaFinFormateada' => $fechaFin->format('d/m/Y'),
                'diasTotales' => $fechaInicio->diffInDays($fechaFin) + 1
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al calcular fecha fin: ' . $e->getMessage()
            ], 500);
        }
    }
    private function desactivarPromocionesExpiradas()
    {
        try {
            $hoy = now()->toDateString();
            
            $promocionesExpiradas = Promocion::where('activo', true)
                ->whereNotNull('fechaFin')
                ->where('fechaFin', '<', $hoy)
                ->get();

            foreach ($promocionesExpiradas as $promocion) {
                $promocion->update(['activo' => false]);
            }

            return $promocionesExpiradas->count();
            
        } catch (\Exception $e) {
            \Log::error('Error al desactivar promociones expiradas: ' . $e->getMessage());
            return 0;
        }
    }
}