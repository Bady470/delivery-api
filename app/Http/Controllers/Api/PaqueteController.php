<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaqueteResource;
use App\Models\Paquete;
use Illuminate\Http\Request;

class PaqueteController extends Controller
{
    public function index(Request $request)
    {
        $query = Paquete::query();

        if($request->has('estado')){
            $query->where('estado', $request->estado);
        }

        if($request->has('camionero_id')){
            $query->where('camionero_id', $request->camionero_id);
        }

        $paquetes = $query->paginate(10);
        return PaqueteResource::collection($paquetes);
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'camionero_id' => 'nullable|exists:users,id',
            'estado' => 'required|in:pendiente,en_ruta,entregado,cancelado',
            'direccion' => 'required|string|max:255'
        ]);

        $paquete = Paquete::create($request->all());
        return new PaqueteResource($paquete);
    }

    public function show(Paquete $paquete)
    {
        return new PaqueteResource($paquete);
    }

    public function update(Request $request, Paquete $paquete)
    {
        $request->validate([
            'descripcion' => 'sometimes|required|string|max:255',
            'camionero_id' => 'sometimes|nullable|exists:users,id',
            'estado' => 'sometimes|required|in:pendiente,en_ruta,entregado,cancelado',
            'direccion' => 'sometimes|required|string|max:255'
        ]);

        $paquete->update($request->all());
        return new PaqueteResource($paquete);
    }

    public function destroy(Paquete $paquete)
    {
        $paquete->delete();
        return response()->json([
            'message' => 'Paquete eliminado correctamente'
        ], 200);
    }
}