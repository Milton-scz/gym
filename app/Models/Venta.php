<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'Venta';
    protected $primaryKey = 'codVenta';
    public $incrementing = true;
    protected $keyType = 'integer';
    public $timestamps = false;

    protected $fillable = [
        'fechaVenta',
        'total',
        'codPagoF'
    ];

     protected $casts = [
        'fechaVenta' => 'datetime', 
        'total' => 'decimal:2'
    ];
    public function pago()
    {
        return $this->belongsTo(Pago::class, 'codPagoF', 'codPago');
    }
    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'codVenta', 'codVenta');
    }
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'DetalleVenta', 'codVenta', 'codProducto')
                    ->withPivot('cantidad', 'subTotal')
                    ->withTimestamps();
    }
    public function usuariosInvolucrados()
    {
        return $this->belongsToMany(User::class, 'InvolucradoVenta', 'codVenta', 'codigo');
    }
    public function involucrados()
    {
        return $this->hasMany(InvolucradoVenta::class, 'codVenta', 'codVenta');
    }
}