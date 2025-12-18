<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrecioServicio extends Model
{
    use HasFactory;

    protected $table = 'PrecioServicio';
    protected $primaryKey = 'codPrecioServicio';
    public $incrementing = true;
    public $timestamps = false;
    protected $keyType = 'int';
    protected $fillable = [
        'codPrecioServicio',
        'tipo',
        'precio',
        'estado',
        'codServicioF'
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'estado' => 'boolean',
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'codServicioF', 'codServicio');
    }
}