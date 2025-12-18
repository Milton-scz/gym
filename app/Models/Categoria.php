<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'Categoria';
    protected $primaryKey = 'codCategoria';
    protected $keyType = 'integer';
    public $incrementing = true;
    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'descripcion',
    ];
    public function productos()
    {
        return $this->hasMany(Producto::class, 'codCategoriaF', 'codCategoria');
    }
}
