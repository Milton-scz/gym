<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permiso extends Model
{
    use HasFactory;

    protected $table = 'permiso'; 
    protected $primaryKey = 'codPermiso'; 

    protected $fillable = [
        'codOpcionF',
        'accion' 
    ];

    public function opcion()
    {
        return $this->belongsTo(Opcion::class, 'codOpcionF', 'codOpcion');
    }

    // Relación con la tabla TipoUsuario
    public function tipoUsuarios()
    {
        return $this->belongsToMany(TipoUsuario::class, 'tipoUsuarioPermiso', 'codPermisoF', 'codTipoUsuarioF');
    }
}
