<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $table = 'Pago';
    protected $primaryKey = 'codPago';
    public $incrementing = true;
    protected $keyType = 'integer';
    public $timestamps = false;

    protected $fillable = [
        'monto',
        'fechaPago',
        'metodoPago',
        'concepto',
        'pagado'
    ];

    protected $casts = [
        'fechaPago' => 'date',
        'monto' => 'decimal:2',
        'pagado' => 'boolean'
    ];
    public function ventas()
    {
        return $this->hasMany(Venta::class, 'codPagoF', 'codPago');
    }
}