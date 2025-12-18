<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembresiaInvolucrado extends Model
{
    use HasFactory;

    protected $table = 'MembresiaInvolucrado';
    protected $primaryKey = ['codMembresia', 'codigo'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'codMembresia',
        'codigo'
    ];

    // Relación con Membresia
    public function membresia()
    {
        return $this->belongsTo(Membresia::class, 'codMembresia', 'codMembresia');
    }

    // Relación con User
    public function usuario()
    {
        return $this->belongsTo(User::class, 'codigo', 'codigo');
    }
}