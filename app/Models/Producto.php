<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'Producto';
    protected $primaryKey = 'codProducto';
    public $incrementing = false;
    public $timestamps = false;
    protected $keyType = 'string';
    protected $fillable = [
        'codProducto',
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'imagenProducto',
        'codCategoriaF'
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer',
    ];
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'codCategoriaF', 'codCategoria');
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }
    public function scopeOrderByPrice($query, $order = 'asc')
    {
        return $query->orderBy('precio', $order);
    }
    public function getEnStockAttribute()
    {
        return $this->stock > 0;
    }
    public function getPrecioFormateadoAttribute()
    {
        return 'Bs' . number_format($this->precio, 2);
    }
    public function disminuirStock($quantity = 1)
    {
        if ($this->stock >= $quantity) {
            $this->stock -= $quantity;
            return $this->save();
        }
        
        return false;
    }
    public function aumentarStock($quantity = 1)
    {
        $this->stock += $quantity;
        return $this->save();
    }
    public function detallesVenta()
    {
        return $this->hasMany(DetalleVenta::class, 'codProducto', 'codProducto');
    }
}