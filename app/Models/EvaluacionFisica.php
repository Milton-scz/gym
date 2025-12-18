<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluacionFisica extends Model
{
    use HasFactory;

    protected $table = 'EvaluacionFisica';

    protected $primaryKey = 'codEvaluacion';
    public $incrementing = true;
    public $timestamps = false;
    protected $fillable = [
        'peso',
        'altura',
        'observacion',
        'fechaEvaluacion',
        'fotoProgreso',
        'codUsuarioF'
    ];

    protected $casts = [
        'peso' => 'decimal:2',
        'altura' => 'decimal:2',
        'fechaEvaluacion' => 'date',
    ];

    /**
     * Relación con el modelo User
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'codUsuarioF', 'codigo');
    }
}