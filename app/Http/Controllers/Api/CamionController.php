<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Camion;
use Illuminate\Http\Request;


class CamionController extends Controller

{
    public function index(Request $request)
    {
        $camiones = Camion::paginate(10);
        return response()->json($camiones);
    }

    public function store(Request $request)
    {
        $request->validate([
            'placa' => 'required|unique:camiones,placa',
            'modelo' => 'required|string',
        ]);

        $camion = Camion::create($request->all());
        return response()->json($camion);
    }


    /**
     * Display the specified resource.
     */
    public function show(Camion $camion)
    {
        return response()->json($camion);
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
// Quita el tipo-hint Camion y usa $id ↓
{
    $camion = Camion::findOrFail($id);
    
    $request->validate([
        'placa' => 'required|unique:camiones,placa,' . $id,
        'modelo' => 'required|string',
    ]);

    $camion->update($request->all());
    return response()->json($camion);
}
    /**
     * Remove the specified resource from storage.
     */
   // En CamionController.php
public function destroy($id)
{
    try {
        $camion = Camion::findOrFail($id);
        $camion->delete();
        
        return response()->json([
            'message' => 'Camión eliminado correctamente',
            'success' => true
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Error al eliminar el camión',
            'error' => $e->getMessage()
        ], 500);
    }
}
}
