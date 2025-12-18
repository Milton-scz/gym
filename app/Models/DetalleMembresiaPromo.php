<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleMembresiaPromo extends Model
{
    use HasFactory;

    protected $table = 'DetalleMembresiaPromo';
    protected $primaryKey = ['codMembresia', 'codPromocion'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'codMembresia',
        'codPromocion',
        'subTotal',
        'fechaInicio',
        'fechaFin'
    ];

    protected $casts = [
        'subTotal' => 'decimal:2',
        'fechaInicio' => 'date',
        'fechaFin' => 'date'
    ];

    public function membresia()
    {
        return $this->belongsTo(Membresia::class, 'codMembresia', 'codMembresia');
    }

    public function promocion()
    {
        return $this->belongsTo(Promocion::class, 'codPromocion', 'codPromocion');
    }
}