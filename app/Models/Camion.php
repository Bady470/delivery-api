<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Camion extends Model
{
      protected $table = 'camiones';

    protected $fillable = ['placa','modelo'];

    // Relación con camioneros (usuarios)
 public function camioneros()
{
    return $this->belongsToMany(User::class, 'camionero_camiones')
        ->withPivot('fecha_asignacion');
}



    // Relación con detalle de paquetes
    public function detallePaquetes()
    {
        return $this->hasMany(DetallePaquete::class);
    }
}
