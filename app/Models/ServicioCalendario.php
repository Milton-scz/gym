<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicioCalendario extends Model
{
    use HasFactory;

    protected $table = 'ServicioCalendario';
    protected $primaryKey = ['codServicio', 'codCalendario'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'codServicio',
        'codCalendario'
    ];

    // Relación con Servicio
    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'codServicio', 'codServicio');
    }

    // Relación con Cronograma
    public function calendario()
    {
        return $this->belongsTo(Calendario::class, 'codCcalendario', 'codCalendario');
    }
}