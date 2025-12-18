<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calendario extends Model
{
    use HasFactory;

    protected $table = 'Calendario';
    protected $primaryKey = 'codCalendario';
    public $timestamps = false;

    protected $fillable = [
        'diaSemana',
        'horaInicio',
        'horaFin',
        'cupoMaximo',
        'estado'
    ];

    protected $casts = [
        'horaInicio' => 'datetime:H:i',
        'horaFin' => 'datetime:H:i',
        'cupoMaximo' => 'integer',
        'estado' => 'boolean'
    ];

    public function servicios()
    {
        return $this->belongsToMany(Servicio::class, 'ServicioCalendario', 'codCalendario', 'codServicio');
    }

    // Relación con ServicioCronograma
    public function servicioCalendarios()
    {
        return $this->hasMany(ServicioCalendario::class, 'codCalendario', 'codCalendario');
    }
}