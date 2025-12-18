<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleCompra extends Model
{
    use HasFactory;

    protected $table = 'DetalleCompra';
    protected $primaryKey = ['codCompra', 'codProducto'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'codCompra',
        'codProducto',
        'cantidad',
        'subTotal'
    ];

    protected $casts = [
        'subTotal' => 'decimal:2',
        'cantidad' => 'integer'
    ];

    public function compra()
    {
        return $this->belongsTo(Compra::class, 'codCompra', 'codCompra');
    }
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'codProducto', 'codProducto');
    }
}