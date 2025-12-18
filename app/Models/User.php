<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasProfilePhoto, Notifiable, TwoFactorAuthenticatable;
    protected $table = 'users';
    protected $primaryKey = 'codigo';
    protected $keyType = 'integer';
    public $incrementing = true;
    protected $fillable = [
        'nombre',
        'apellidoPaterno',
        'apellidoMaterno',
        'carnetIdentidad',
        'celular',
        'activo',
        'especialidad',
        'name',
        'email',
        'password',
        'codTipoUsuarioF'
    ];
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];
    protected $appends = [
        'profile_photo_url',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
            'carnetIdentidad' => 'integer',
            'celular' => 'integer',
        ];
    }
    public function tipoUsuario()
    {
        return $this->belongsTo(TipoUsuario::class, 'codTipoUsuarioF', 'codTipoUsuario');
    }
    public function ventasInvolucradas()
    {
        return $this->belongsToMany(Venta::class, 'InvolucradoVenta', 'codigo', 'codVenta');
    }
    public function involucramientos()
    {
        return $this->hasMany(InvolucradoVenta::class, 'codigo', 'codigo');
    }
      public function membresias()
    {
        return $this->belongsToMany(Membresia::class, 'MembresiaInvolucrado', 'codigo', 'codMembresia');
    }

    public function membresiaInvolucrados()
    {
        return $this->hasMany(MembresiaInvolucrado::class, 'codigo', 'codigo');
    }
    public $timestamps = false;
}