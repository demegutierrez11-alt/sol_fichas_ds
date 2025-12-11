<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SolFichaDs;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SolFichaDsController extends Controller
{
   
    public function index(): JsonResponse
    {
        $fichas = SolFichaDs::orderBy('created_at', 'desc')->paginate(10);
        
        return response()->json([
            'success' => true,
            'data' => $fichas
        ], 200);
    }

   
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nivel_estudios_padre' => 'required|integer',
            'nivel_estudios_madre' => 'required|integer',
            'con_quien_vives' => 'required|string|max:255',
            'ingresos_padre' => 'required|numeric|min:0',
            'ingresos_madre' => 'required|numeric|min:0',
            'ingresos_hermano' => 'required|numeric|min:0',
            'ingresos_propios' => 'required|numeric|min:0',
            'total_ingresos' => 'required|numeric|min:0',
            'ocupacion_padre' => 'required|string|max:255',
            'ocupacion_madre' => 'required|string|max:255',
            'de_quien_dependes' => 'required|string|max:255',
            'casa_vives' => 'required|string|max:255',
            'cuartos_casa' => 'required|integer|min:1',
        ]);

        $ficha = SolFichaDs::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Ficha creada exitosamente',
            'data' => $ficha
        ], 201);
    }

    
    public function show(string $id): JsonResponse
    {
        $ficha = SolFichaDs::find($id);

        if (!$ficha) {
            return response()->json([
                'success' => false,
                'message' => 'Ficha no encontrada'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $ficha
        ], 200);
    }

    
    public function update(Request $request, string $id): JsonResponse
    {
        $ficha = SolFichaDs::find($id);

        if (!$ficha) {
            return response()->json([
                'success' => false,
                'message' => 'Ficha no encontrada'
            ], 404);
        }

        $validated = $request->validate([
            'nivel_estudios_padre' => 'sometimes|integer',
            'nivel_estudios_madre' => 'sometimes|integer',
            'con_quien_vives' => 'sometimes|string|max:255',
            'ingresos_padre' => 'sometimes|numeric|min:0',
            'ingresos_madre' => 'sometimes|numeric|min:0',
            'ingresos_hermano' => 'sometimes|numeric|min:0',
            'ingresos_propios' => 'sometimes|numeric|min:0',
            'total_ingresos' => 'sometimes|numeric|min:0',
            'ocupacion_padre' => 'sometimes|string|max:255',
            'ocupacion_madre' => 'sometimes|string|max:255',
            'de_quien_dependes' => 'sometimes|string|max:255',
            'casa_vives' => 'sometimes|string|max:255',
            'cuartos_casa' => 'sometimes|integer|min:1',
        ]);

        $ficha->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Ficha actualizada exitosamente',
            'data' => $ficha
        ], 200);
    }

    
    public function destroy(string $id): JsonResponse
    {
        $ficha = SolFichaDs::find($id);

        if (!$ficha) {
            return response()->json([
                'success' => false,
                'message' => 'Ficha no encontrada'
            ], 404);
        }

        $ficha->delete();

        return response()->json([
            'success' => true,
            'message' => 'Ficha eliminada exitosamente'
        ], 200);
    }
}