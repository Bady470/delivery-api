<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePaquete extends Model
{
     protected $fillable = [
        'paquete_id','tipo_mercancia_id','dimension','peso','fecha_entrega','camion_id','user_id'
    ];

    public function paquete()
    {
        return $this->belongsTo(Paquete::class);
    }

    public function tipoMercancia()
    {
        return $this->belongsTo(TipoMercancia::class);
    }

    public function camion()
    {
        return $this->belongsTo(Camion::class);
    }

    public function camionero()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
