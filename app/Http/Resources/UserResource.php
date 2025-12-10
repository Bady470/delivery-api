<?php


namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'nombre_completo' => $this->role === 'camionero' 
                ? trim($this->nombre . ' ' . $this->apellido) 
                : $this->name,
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'email' => $this->email,
            'role' => $this->role,
            'telefono' => $this->telefono,
            'fecha_nac' => $this->fecha_nac,
            'licencia' => $this->licencia,
            'doc' => $this->doc,
            'camion' => $this->whenLoaded('camion', function () {
                return [
                    'id' => $this->camion->id,
                    'placa' => $this->camion->placa,
                    'modelo' => $this->camion->modelo,
                ];
            }),
            'created_at' => optional($this->created_at)->format('Y-m-d H:i:s'),
        ];
    }
}