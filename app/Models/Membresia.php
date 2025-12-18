<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membresia extends Model
{
    use HasFactory;

    protected $table = 'Membresia';
    protected $primaryKey = 'codMembresia';
    public $timestamps = false;

    protected $fillable = [
        'descripcion',
        'costoTotal',
        'fechaRegistro',
        'codPagoF'
    ];

    protected $casts = [
        'costoTotal' => 'decimal:2',
        'fechaRegistro' => 'date'
    ];

    public function servicios()
    {
        return $this->belongsToMany(Servicio::class, 'DetalleMembresia', 'codMembresia', 'codServicio');
    }

    public function pago()
    {
        return $this->belongsTo(Pago::class, 'codPagoF', 'codPago');
    }

    public function usuarios()
    {
        return $this->belongsToMany(User::class, 'MembresiaInvolucrado', 'codMembresia', 'codigo');
    }

    public function detalleMembresias()
    {
        return $this->hasMany(DetalleMembresia::class, 'codMembresia', 'codMembresia');
    }
       public function detalleMembresiaPromos()
    {
        return $this->hasMany(DetalleMembresiaPromo::class, 'codMembresia', 'codMembresia');
    }

    public function membresiaInvolucrados()
    {
        return $this->hasMany(MembresiaInvolucrado::class, 'codMembresia', 'codMembresia');
    }
}