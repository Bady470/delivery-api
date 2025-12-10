<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
     // Listar usuarios con filtros y paginación
public function index(Request $request)
    {
        $query = User::query();
        
        // Filtro por rol si viene en la solicitud
        if ($request->has('role')) {
            $query->where('role', $request->role);
        }
        
        // También puedes manejar el filtro por parámetro de ruta
        if ($request->route()->hasParameter('role')) {
            $query->where('role', $request->route()->parameter('role'));
        }
        
        $users = $query->get();
        return UserResource::collection($users);
    }
    
    // Método específico para camioneros
   // En tu UserController o CamioneroController
public function camioneros()
{
    $camioneros = User::where('role', 'camionero')
        ->with('camiones') // Cargar la relación
        ->get();
    
    return UserResource::collection($camioneros);
}
    
    // Crear usuario
    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = bcrypt($data['password']);
        $user = User::create($data);

        return new UserResource($user);
    }

    // Mostrar usuario
    public function show(User $user)
    {
        return new UserResource($user);
    }

    // Actualizar usuario
    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();
        if(isset($data['password'])){
            $data['password'] = bcrypt($data['password']);
        }
        $user->update($data);
        return new UserResource($user);
    }

    // Eliminar usuario
  public function destroy($id)
{
    $user = User::find($id);

    if (!$user) {
        return response()->json(['message' => 'Usuario no encontrado'], 404);
    }

    if ($user->role !== 'camionero') {
        return response()->json(['message' => 'Solo se pueden eliminar camioneros'], 403);
    }

    $user->delete();

    return response()->json(['message' => 'Camionero eliminado con éxito'], 200);
}



public function updateCamionero(Request $request, $id)
{
    $user = User::findOrFail($id);

    $user->update($request->only([
        'nombre', 'apellido', 'email', 'telefono', 'licencia', 'doc'
    ]));

    return response()->json(['message' => 'Actualizado correctamente']);
}

public function perfilCamionero(Request $request)
{
    $user = $request->user();

    if ($user->role !== 'camionero') {
        return response()->json(['message' => 'No autorizado'], 403);
    }

    return response()->json([
        'user' => new UserResource($user->load('camiones', 'detallePaquetes'))
    ]);
}

    
}
