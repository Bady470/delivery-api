<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TipoMercanciaResource;
use App\Models\TipoMercancia;
use Illuminate\Http\Request;



class TipoMercanciaController extends Controller
{
    public function index()
    {
        $tipos = TipoMercancia::all();
        return TipoMercanciaResource::collection($tipos);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required|string|unique:tipo_mercancias,tipo'
        ]);

        $tipo = TipoMercancia::create($request->all());
        return new TipoMercanciaResource($tipo);
    }

    public function show(TipoMercancia $tipoMercancia)
    {
        return new TipoMercanciaResource($tipoMercancia);
    }

    public function update(Request $request, TipoMercancia $tipoMercancia)
    {
        $request->validate([
            'nombre' => 'required|string|unique:tipos_mercancia,nombre,' . $tipoMercancia->id
        ]);

        $tipoMercancia->update($request->all());
        return new TipoMercanciaResource($tipoMercancia);
    }

    public function destroy(TipoMercancia $tipoMercancia)
    {
        $tipoMercancia->delete();
        return response()->json(['message' => 'Tipo de mercancía eliminado correctamente']);
    }
}
