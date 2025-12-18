<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Promocion extends Model
{
    protected $table = 'Promocion';
    protected $primaryKey = 'codPromocion';
    public $incrementing = true;
    protected $keyType = 'integer';
    public $timestamps = false;
    
    protected $fillable = [
        'nombre',
        'descripcion',
        'duracionMeses',
        'porcentajeDescuento',
        'precioTotal',
        'activo',
        'fechaInicio', 
        'fechaFin', 
    ];
    
    protected $casts = [
        'duracionMeses' => 'integer',
        'porcentajeDescuento' => 'integer',
        'precioTotal' => 'decimal:2',
        'activo' => 'boolean',
        'fechaInicio' => 'date', 
        'fechaFin' => 'date', 
    ];

    protected function casts(): array
    {
        return [
            'duracionMeses' => 'integer',
            'porcentajeDescuento' => 'integer',
            'precioTotal' => 'decimal:2',
            'activo' => 'boolean',
            'fechaInicio' => 'date', 
            'fechaFin' => 'date', // Añadido aquí
        ];
    }

    public function servicios()
    {
        return $this->belongsToMany(
            Servicio::class,
            'ServicioPromocion', 
            'codPromocion',      
            'codServicio',       
            'codPromocion',     
            'codServicio'        
        )->withPivot('precioPromo');
    }

    public function scopeActivo($query)
    {
        return $query->where('activo', true);
    }

    public function scopeInactivo($query)
    {
        return $query->where('activo', false);
    }

    public function scopeConDescuentoMinimo($query, $minDiscount = 10)
    {
        return $query->where('porcentajeDescuento', '>=', $minDiscount);
    }

    public function scopeConDuracion($query, $months)
    {
        return $query->where('duracionMeses', $months);
    }

    public function scopeConFechaInicio($query, $fecha)
    {
        return $query->where('fechaInicio', $fecha);
    }

    public function scopeConFechaFin($query, $fecha)
    {
        return $query->where('fechaFin', $fecha);
    }

    public function scopeDespuesDeFecha($query, $fecha)
    {
        return $query->where('fechaInicio', '>=', $fecha);
    }

    public function scopeAntesDeFecha($query, $fecha)
    {
        return $query->where('fechaInicio', '<=', $fecha);
    }

    // NUEVOS SCOPES PARA FECHA FIN
    public function scopeVigentes($query)
    {
        $hoy = now()->toDateString();
        return $query->where('fechaInicio', '<=', $hoy)
                    ->where('fechaFin', '>=', $hoy);
    }

    public function scopeExpirados($query)
    {
        $hoy = now()->toDateString();
        return $query->where('fechaFin', '<', $hoy);
    }

    public function scopeFuturos($query)
    {
        $hoy = now()->toDateString();
        return $query->where('fechaInicio', '>', $hoy);
    }

    public function scopeConRangoFechas($query, $fechaInicio, $fechaFin)
    {
        return $query->where('fechaInicio', '>=', $fechaInicio)
                    ->where('fechaFin', '<=', $fechaFin);
    }

    public function estaActiva()
    {
        return $this->activo === true;
    }

    public function estaInactiva()
    {
        return $this->activo === false;
    }

    // NUEVOS MÉTODOS PARA ESTADO DE VIGENCIA
    public function estaVigente()
    {
        if (!$this->fechaInicio || !$this->fechaFin) {
            return false;
        }
        
        $hoy = now()->toDateString();
        return $this->fechaInicio <= $hoy && $this->fechaFin >= $hoy;
    }

    public function estaExpirada()
    {
        if (!$this->fechaFin) {
            return false;
        }
        
        $hoy = now()->toDateString();
        return $this->fechaFin < $hoy;
    }

    public function esFutura()
    {
        if (!$this->fechaInicio) {
            return false;
        }
        
        $hoy = now()->toDateString();
        return $this->fechaInicio > $hoy;
    }

    public function activar()
    {
        $this->update(['activo' => true]);
    }

    public function desactivar()
    {
        $this->update(['activo' => false]);
    }

    public function getDescuentoDecimalAttribute()
    {
        return $this->porcentajeDescuento / 100;
    }

    public function getDescuentoFormateadoAttribute()
    {
        return $this->porcentajeDescuento . '%';
    }

    public function getDuracionFormateadaAttribute()
    {
        if ($this->duracionMeses == 1) {
            return '1 mes';
        } elseif ($this->duracionMeses == 12) {
            return '1 año';
        } else {
            return $this->duracionMeses . ' meses';
        }
    }

    public function getFechaInicioFormateadaAttribute()
    {
        return $this->fechaInicio ? $this->fechaInicio->format('d/m/Y') : 'No definida';
    }

    public function getFechaInicioFormatoLargoAttribute()
    {
        return $this->fechaInicio ? $this->fechaInicio->format('d \d\e F \d\e Y') : 'No definida';
    }

    // NUEVOS MÉTODOS PARA FECHA FIN
    public function getFechaFinFormateadaAttribute()
    {
        return $this->fechaFin ? $this->fechaFin->format('d/m/Y') : 'No definida';
    }

    public function getFechaFinFormatoLargoAttribute()
    {
        return $this->fechaFin ? $this->fechaFin->format('d \d\e F \d\e Y') : 'No definida';
    }

    public function getRangoFechasAttribute()
    {
        if (!$this->fechaInicio || !$this->fechaFin) {
            return 'No definido';
        }
        
        return $this->fechaInicio->format('d/m/Y') . ' - ' . $this->fechaFin->format('d/m/Y');
    }

    public function getDiasRestantesAttribute()
    {
        if (!$this->fechaFin || $this->estaExpirada()) {
            return 0;
        }
        
        $hoy = now()->startOfDay();
        $fechaFin = $this->fechaFin->startOfDay();
        
        return $hoy->diffInDays($fechaFin, false);
    }

    public function getDiasTranscurridosAttribute()
    {
        if (!$this->fechaInicio) {
            return 0;
        }
        
        $hoy = now()->startOfDay();
        $fechaInicio = $this->fechaInicio->startOfDay();
        
        return $fechaInicio->diffInDays($hoy, false);
    }

    public function getDiasTotalesAttribute()
    {
        if (!$this->fechaInicio || !$this->fechaFin) {
            return 0;
        }
        
        return $this->fechaInicio->diffInDays($this->fechaFin) + 1;
    }

    public function getProgresoAttribute()
    {
        if (!$this->fechaInicio || !$this->fechaFin || $this->esFutura()) {
            return 0;
        }
        
        if ($this->estaExpirada()) {
            return 100;
        }
        
        $diasTotales = $this->getDiasTotalesAttribute();
        $diasTranscurridos = $this->getDiasTranscurridosAttribute();
        
        return min(100, max(0, ($diasTranscurridos / $diasTotales) * 100));
    }

    public function tieneFechaInicio()
    {
        return !is_null($this->fechaInicio);
    }

    public function tieneFechaFin()
    {
        return !is_null($this->fechaFin);
    }

    public function tieneRangoFechas()
    {
        return $this->tieneFechaInicio() && $this->tieneFechaFin();
    }

    public function establecerFechaInicio($fecha = null)
    {
        $this->update(['fechaInicio' => $fecha ?? now()->toDateString()]);
    }

    public function establecerFechaFin($fecha = null)
    {
        $this->update(['fechaFin' => $fecha]);
    }

    public function establecerRangoFechas($fechaInicio, $fechaFin)
    {
        $this->update([
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin
        ]);
    }

    public function limpiarFechaInicio()
    {
        $this->update(['fechaInicio' => null]);
    }

    public function limpiarFechaFin()
    {
        $this->update(['fechaFin' => null]);
    }

    public function limpiarRangoFechas()
    {
        $this->update([
            'fechaInicio' => null,
            'fechaFin' => null
        ]);
    }

    public function extenderVigencia($dias)
    {
        if ($this->fechaFin) {
            $nuevaFechaFin = $this->fechaFin->addDays($dias);
            $this->update(['fechaFin' => $nuevaFechaFin]);
        }
    }

    public function getPrecioTotalFormateadoAttribute()
    {
        return 'Bs. ' . number_format($this->precioTotal, 2);
    }

    public function getPrecioConDescuentoAttribute()
    {
        return $this->precioTotal;
    }

    public function getPrecioConDescuentoFormateadoAttribute()
    {
        return 'Bs. ' . number_format($this->precioTotal, 2);
    }

    public function getPrecioSinDescuentoAttribute()
    {
        if (!$this->relationLoaded('servicios')) {
            return 0;
        }

        $precioTotalSinDescuento = $this->servicios->sum(function($servicio) {
            $precioPromo = $servicio->pivot->precioPromo;
            $factorDescuento = 1 - ($this->porcentajeDescuento / 100);
            
            if ($factorDescuento > 0) {
                return $precioPromo / $factorDescuento;
            }
            
            return $precioPromo;
        });
        
        return $precioTotalSinDescuento;
    }

    public function getPrecioSinDescuentoFormateadoAttribute()
    {
        return 'Bs. ' . number_format($this->getPrecioSinDescuentoAttribute(), 2);
    }

    public function getAhorroTotalAttribute()
    {
        $precioSinDescuento = $this->getPrecioSinDescuentoAttribute();
        return $precioSinDescuento - $this->precioTotal;
    }

    public function getAhorroTotalFormateadoAttribute()
    {
        return 'Bs. ' . number_format($this->getAhorroTotalAttribute(), 2);
    }

    public function getAhorroPorServicioAttribute()
    {
        if (!$this->relationLoaded('servicios')) {
            return collect();
        }

        return $this->servicios->map(function($servicio) {
            $precioPromo = $servicio->pivot->precioPromo;
            $factorDescuento = 1 - ($this->porcentajeDescuento / 100);
            
            $precioOriginal = $factorDescuento > 0 ? $precioPromo / $factorDescuento : $precioPromo;
            $ahorro = $precioOriginal - $precioPromo;
            
            return [
                'servicio' => $servicio,
                'precioOriginal' => $precioOriginal,
                'precioPromo' => $precioPromo,
                'ahorro' => $ahorro
            ];
        });
    }

    public function tieneServicios()
    {
        return $this->servicios()->exists();
    }

    public function contarServicios()
    {
        return $this->servicios()->count();
    }

    public function agregarServicio($servicioId, $precioPromo = null)
    {
        $this->servicios()->attach($servicioId, ['precioPromo' => $precioPromo]);
    }

    public function removerServicio($servicioId)
    {
        $this->servicios()->detach($servicioId);
    }

    public function sincronizarServicios(array $servicioIdsWithPrices = [])
    {
        $this->servicios()->sync($servicioIdsWithPrices);
    }

    public function calcularPrecioTotal()
    {
        if (!$this->relationLoaded('servicios')) {
            return 0;
        }

        return $this->servicios->sum(function($servicio) {
            return $servicio->pivot->precioPromo;
        });
    }

    public function calcularPrecioSinDescuento()
    {
        if (!$this->relationLoaded('servicios')) {
            return 0;
        }

        return $this->servicios->sum(function($servicio) {
            $precioPromo = $servicio->pivot->precioPromo;
            $factorDescuento = 1 - ($this->porcentajeDescuento / 100);
            
            if ($factorDescuento > 0) {
                return $precioPromo / $factorDescuento;
            }
            
            return $precioPromo;
        });
    }
public function puedeActivarManualmente()
{

    if ($this->estaExpirada()) {
        return false;
    }
    
    return true;
}
    public function actualizarPrecioTotal()
    {
        $this->precioTotal = $this->calcularPrecioTotal();
        $this->save();
    }

    public function validarPrecios()
    {
        if (!$this->relationLoaded('servicios')) {
            return false;
        }

        $precioCalculado = $this->calcularPrecioTotal();
        return abs($precioCalculado - $this->precioTotal) < 0.01;
    }

    public function getPrecioOriginalServicio($servicioId)
    {
        $servicio = $this->servicios->where('codServicio', $servicioId)->first();
        
        if (!$servicio) {
            return 0;
        }

        $precioPromo = $servicio->pivot->precioPromo;
        $factorDescuento = 1 - ($this->porcentajeDescuento / 100);
        
        return $factorDescuento > 0 ? $precioPromo / $factorDescuento : $precioPromo;
    }

    public function getAhorroServicio($servicioId)
    {
        $precioOriginal = $this->getPrecioOriginalServicio($servicioId);
        $servicio = $this->servicios->where('codServicio', $servicioId)->first();
        
        if (!$servicio) {
            return 0;
        }

        return $precioOriginal - $servicio->pivot->precioPromo;
    }
}