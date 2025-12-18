<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    protected $table = 'Servicio';
    protected $primaryKey = 'codServicio';
    public $incrementing = true;
    protected $keyType = 'integer';
    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
    ];
    protected $casts = [
        'estado' => 'boolean',
    ];
    
    protected function casts(): array
    {
        return [
            'estado' => 'boolean',
        ];
    }
    
    public function scopeActivo($query)
    {
        return $query->where('estado', true);
    }
    
    public function scopeInactivo($query)
    {
        return $query->where('estado', false);
    }
    
    public function estaActivo()
    {
        return $this->estado === true;
    }
    
    public function estaInactivo()
    {
        return $this->estado === false;
    }
    
    public function activar()
    {
        $this->update(['estado' => true]);
    }
    
    public function desactivar()
    {
        $this->update(['estado' => false]);
    }
    
    public function membresias()
    {
        return $this->belongsToMany(Membresia::class, 'DetalleMembresia', 'codServicio', 'codMembresia');
    }

    public function calendarios()
    {
        return $this->belongsToMany(Calendario::class, 'ServicioCalendario', 'codServicio', 'codCalendario');
    }

    public function detalleMembresias()
    {
        return $this->hasMany(DetalleMembresia::class, 'codServicio', 'codServicio');
    }
    public function precioServicios()
    {
        return $this->hasMany(PrecioServicio::class, 'codServicioF', 'codServicio');
    }
    public function getPrecioMensualAttribute()
    {
        $precioMensual = $this->precioServicios()
            ->where('tipo', 'Mensual')
            ->where('estado', true)
            ->first();
            
        return $precioMensual ? $precioMensual->precio : 0;
    }


    public function getPrecioMensualFormateadoAttribute()
    {
        return '$' . number_format($this->getPrecioMensualAttribute(), 2);
    }
}