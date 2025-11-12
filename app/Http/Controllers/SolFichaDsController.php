<?php

namespace App\Http\Controllers;

use App\Models\SolFichaDs;
use Illuminate\Http\Request;

class SolFichaDsController extends Controller
{
    public function index()
    {
        $fichas = SolFichaDs::orderBy('id', 'desc')->paginate(10);
        return view('fichas.index', compact('fichas'));
    }

    public function create()
    {
        return view('fichas.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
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
            'cuartos_casa' => 'required|integer',
        ]);

        try {
            SolFichaDs::create($validatedData);

            return redirect()
                ->route('fichas.index')
                ->with('success', 'Ficha Ds creada exitosamente');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error al crear ficha Ds: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $ficha = SolFichaDs::findOrFail($id);
        return view('fichas.show', compact('ficha'));
    }

    public function edit($id)
    {
        $ficha = SolFichaDs::findOrFail($id);
        return view('fichas.edit', compact('ficha'));
    }

    public function update(Request $request, $id)
    {
        try {
            $ficha = SolFichaDs::findOrFail($id);
            
            $validatedData = $request->validate([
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
                'cuartos_casa' => 'required|integer',
            ]);

            $ficha->update($validatedData);

            return redirect()
                ->route('fichas.index')
                ->with('success', 'Ficha Ds actualizada exitosamente');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error al actualizar ficha: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $ficha = SolFichaDs::findOrFail($id);
            $ficha->delete();

            return redirect()
                ->route('fichas.index')
                ->with('success', 'Ficha eliminada exitosamente');

        } catch (\Exception $e) {
            return redirect()
                ->route('fichas.index')
                ->with('error', 'Error al eliminar la ficha: ' . $e->getMessage());
        }
    }
}