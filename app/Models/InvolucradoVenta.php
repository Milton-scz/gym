<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvolucradoVenta extends Model
{

    protected $table = 'InvolucradoVenta';
    
    protected $primaryKey = ['codVenta', 'codigo'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'codVenta',
        'codigo'
    ];

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'codVenta', 'codVenta');
    }
    public function usuario()
    {
        return $this->belongsTo(User::class, 'codigo', 'codigo');
    }
    public function getNombreCompletoAttribute(): string
    {
        return $this->usuario ? 
            "{$this->usuario->nombre} {$this->usuario->apellidoPaterno} {$this->usuario->apellidoMaterno}" : 
            'Usuario no encontrado';
    }
    public function getEmailAttribute(): ?string
    {
        return $this->usuario?->email;
    }
    public function getTipoUsuarioAttribute(): ?string
    {
        return $this->usuario?->codTipoUsuarioF?->nombre;
    }
}