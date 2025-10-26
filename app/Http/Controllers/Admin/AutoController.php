<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Auto;
use Illuminate\Http\Request;

class AutoController extends Controller
{
    /**
     * Mostrar lista de autos
     */
    public function index()
    {
        $autos = Auto::latest()->paginate(10);
        return view('admin.autos.index', compact('autos'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return view('admin.autos.create');
    }

    /**
     * Guardar nuevo auto
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'anio' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'precio' => 'required|numeric|min:0',
            'descripcion' => 'required|string',
            'imagen' => 'required|url',
            'modelo_3d' => 'nullable|url',
        ]);

        Auto::create($validated);

        return redirect()->route('admin.autos.index')
            ->with('success', 'Auto creado exitosamente');
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit(Auto $auto)
    {
        return view('admin.autos.edit', compact('auto'));
    }

    /**
     * Actualizar auto
     */
    public function update(Request $request, Auto $auto)
    {
        $validated = $request->validate([
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'anio' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'precio' => 'required|numeric|min:0',
            'descripcion' => 'required|string',
            'imagen' => 'required|url',
            'modelo_3d' => 'nullable|url',
        ]);

        $auto->update($validated);

        return redirect()->route('admin.autos.index')
            ->with('success', 'Auto actualizado exitosamente');
    }

    /**
     * Eliminar auto
     */
    public function destroy(Auto $auto)
    {
        $auto->delete();

        return redirect()->route('admin.autos.index')
            ->with('success', 'Auto eliminado exitosamente');
    }
}
