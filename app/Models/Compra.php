<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    use HasFactory;

    protected $table = 'Compra';
    protected $primaryKey = 'codCompra';
    public $incrementing = true;
    protected $keyType = 'integer';
    public $timestamps = false;

    protected $fillable = [
        'fechaCompra',
        'total',
        'codUsuarioF'
    ];

    protected $casts = [
        'fechaCompra' => 'date',
        'total' => 'decimal:2'
    ];
    public function usuario()
    {
        return $this->belongsTo(User::class, 'codUsuarioF', 'codigo');
    }
    public function detalles()
    {
        return $this->hasMany(DetalleCompra::class, 'codCompra', 'codCompra');
    }
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'DetalleCompra', 'codCompra', 'codProducto')
                    ->withPivot('cantidad', 'subTotal')
                    ->withTimestamps();
    }
}