<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paquete extends Model
{
     protected $fillable = ['descripcion','camionero_id','estado','direccion','pedido_id'];

  public function camionero()
{
    return $this->belongsTo(User::class, 'camionero_id');
}



    public function detalle()
    {
        return $this->hasOne(DetallePaquete::class);
    }
}
