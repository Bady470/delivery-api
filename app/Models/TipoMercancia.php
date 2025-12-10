<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoMercancia extends Model
{
    protected $table = 'tipo_mercancias';
     protected $fillable = ['tipo'];

    public function detallePaquetes()
    {
        return $this->hasMany(DetallePaquete::class);
    }
}
