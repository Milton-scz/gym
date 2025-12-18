<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServicioPromocion extends Model
{
    protected $table = 'ServicioPromocion';
    public $incrementing = false;
    protected $primaryKey = ['codServicio', 'codPromocion'];
    public $timestamps = false;
    
    protected $fillable = [
        'codServicio',
        'codPromocion',
        'precioPromo', // Agregado
    ];

    protected $casts = [
        'precioPromo' => 'decimal:2', // Agregado
    ];

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'codServicio', 'codServicio');
    }

    public function promocion()
    {
        return $this->belongsTo(Promocion::class, 'codPromocion', 'codPromocion');
    }

    // Nuevos métodos para el precioPromo
    public function getPrecioPromoFormateadoAttribute()
    {
        return 'Bs' . number_format($this->precioPromo, 2);
    }

    public function getAhorroServicioAttribute()
    {
        // Asumiendo que el servicio tiene un precio regular
        if ($this->servicio && isset($this->servicio->precio)) {
            return $this->servicio->precio - $this->precioPromo;
        }
        return 0;
    }

    public function getAhorroServicioFormateadoAttribute()
    {
        return '$' . number_format($this->getAhorroServicioAttribute(), 2);
    }

    public function getPorcentajeAhorroAttribute()
    {
        if ($this->servicio && isset($this->servicio->precio) && $this->servicio->precio > 0) {
            return (($this->servicio->precio - $this->precioPromo) / $this->servicio->precio) * 100;
        }
        return 0;
    }

    public function getPorcentajeAhorroFormateadoAttribute()
    {
        return number_format($this->getPorcentajeAhorroAttribute(), 2) . '%';
    }

    protected function setKeysForSaveQuery($query)
    {
        $keys = $this->getKeyName();
        if(!is_array($keys)){
            return parent::setKeysForSaveQuery($query);
        }

        foreach($keys as $keyName){
            $query->where($keyName, '=', $this->getKeyForSaveQuery($keyName));
        }

        return $query;
    }

    protected function getKeyForSaveQuery($keyName = null)
    {
        if(is_null($keyName)){
            $keyName = $this->getKeyName();
        }

        if (isset($this->original[$keyName])) {
            return $this->original[$keyName];
        }

        return $this->getAttribute($keyName);
    }
}