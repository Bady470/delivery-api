<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Camion;
use Illuminate\Http\Request;

class CamioneroController extends Controller
{
    /**
     * Mostrar el perfil del camionero
     */
 public function perfil($id)
    {
        try {
            // Obtener el camionero con sus relaciones
            $camionero = User::where('role', 'camionero')
                ->with(['camiones', 'paquetes'])
                ->findOrFail($id);
            
            // Calcular estadísticas básicas
            $estadisticas = [
                'total_paquetes' => $camionero->paquetes->count(),
                'pendientes' => $camionero->paquetes->where('estado', 'pendiente')->count(),
                'en_ruta' => $camionero->paquetes->where('estado', 'en_ruta')->count(),
                'entregados' => $camionero->paquetes->where('estado', 'entregado')->count(),
                'cancelados' => $camionero->paquetes->where('estado', 'cancelado')->count(),
                'total_camiones' => $camionero->camiones->count(),
            ];
            
            return response()->json([
                'success' => true,
                'data' => [
                    'camionero' => $camionero,
                    'estadisticas' => $estadisticas
                ]
            ]);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Camionero no encontrado'
            ], 404);
            
        } catch (\Exception $e) {
            // Retornar el error para debugging
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el perfil',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }


    /**
     * Asignar un camión a un camionero
     */
    public function asignarCamion(Request $request, $id)
    {
        $request->validate([
            'camion_id' => 'required|exists:camiones,id',
        ]);

        $camionero = User::where('role', 'camionero')->findOrFail($id);
        $camion = Camion::findOrFail($request->camion_id);

        // Validar si el camión ya está asignado
        if ($camion->camionero_id) {
            return response()->json(['message' => 'El camión ya está asignado a otro camionero'], 422);
        }

        $camion->camionero_id = $camionero->id;
        $camion->save();

        return response()->json([
            'message' => 'Camión asignado correctamente',
            'camion' => $camion,
        ]);
    }

    /**
     * Marcar paquete como entregado (si ya tenías esto)
     */
   public function marcarEntregado(Request $request, $id)
{
    try {
        $request->validate([
            'observaciones' => 'nullable|string|max:500'
        ]);

        // Buscar el paquete
        $paquete = \App\Models\Paquete::findOrFail($id);
        
        // Verificar que el usuario autenticado sea un camionero
        $user = auth()->user();
        
        if ($user->role !== 'camionero') {
            return response()->json([
                'success' => false,
                'message' => 'Solo los camioneros pueden marcar paquetes como entregados'
            ], 403);
        }
        
        // Verificar que el camionero autenticado sea el asignado al paquete
        if ($paquete->camionero_id != $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para marcar este paquete como entregado'
            ], 403);
        }

        // Verificar que el paquete esté en estado 'en_ruta'
        if ($paquete->estado !== 'en_ruta') {
            return response()->json([
                'success' => false,
                'message' => 'Solo se pueden marcar como entregados paquetes en estado "en ruta"'
            ], 422);
        }

        // Actualizar el paquete
        $paquete->update([
            'estado' => 'entregado',
            'observaciones' => $request->input('observaciones'),
            'fecha_entrega' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Paquete marcado como entregado exitosamente',
            'data' => $paquete
        ]);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Paquete no encontrado'
        ], 404);
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error de validación',
            'errors' => $e->errors()
        ], 422);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error al marcar el paquete como entregado',
            'error' => $e->getMessage()
        ], 500);
    }
}
}
