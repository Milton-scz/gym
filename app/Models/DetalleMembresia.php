<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleMembresia extends Model
{
    use HasFactory;

    protected $table = 'DetalleMembresia';
    protected $primaryKey = ['codMembresia', 'codServicio'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'codMembresia',
        'codServicio',
        'tipo',
        'cantidad',
        'subTotal',
        'fechaInicio',
        'fechaFin'
    ];

    protected $casts = [
        'cantidad' => 'integer',
        'subTotal' => 'decimal:2',
        'fechaInicio' => 'date',
        'fechaFin' => 'date'
    ];

    // Relación con Membresia
    public function membresia()
    {
        return $this->belongsTo(Membresia::class, 'codMembresia', 'codMembresia');
    }

    // Relación con Servicio
    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'codServicio', 'codServicio');
    }
}