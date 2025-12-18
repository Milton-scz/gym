<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntecedenteMedico extends Model
{
    use HasFactory;

    protected $table = 'AntecedenteMedico';

    protected $primaryKey = 'codAntecedente';
    public $incrementing = true;
    public $timestamps = false;
    protected $fillable = [
        'enfermedadBase',
        'operacionLesion',
        'fechaRegistro',
        'codUsuarioF'
    ];

    protected $casts = [
        'fechaRegistro' => 'date',
    ];

    /**
     * Relación con el modelo User
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'codUsuarioF', 'codigo');
    }
}