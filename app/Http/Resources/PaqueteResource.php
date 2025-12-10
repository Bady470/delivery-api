<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaqueteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'descripcion' => $this->descripcion,
            'estado' => $this->estado,
            'direccion' => $this->direccion,
            'camionero' => $this->camionero ? [
                'id' => $this->camionero->id,
                'nombre_completo' => $this->camionero->nombre . ' ' . $this->camionero->apellido,
                'email' => $this->camionero->email,
                'telefono' => $this->camionero->telefono
            ] : null,
            'detalle' => $this->detalle ? [
                'tipo_mercancia' => $this->detalle->tipoMercancia ? $this->detalle->tipoMercancia->nombre : null,
                'dimension' => $this->detalle->dimension,
                'peso' => $this->detalle->peso,
                'fecha_entrega' => $this->detalle->fecha_entrega,
                'camion_id' => $this->detalle->camion_id
            ] : null,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
