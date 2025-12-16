<?php

namespace App\Http\Controllers;

use App\Models\Fundraising;
use Illuminate\Http\Request;

class FundraisingController extends Controller
{
    // Mostrar lista de recaudaciones
    public function index()
    {
        $recaudaciones = Fundraising::all();
        return view('fundraisings.index', compact('recaudaciones'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('fundraisings.create');
    }

    // Guardar nueva recaudación
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'meta' => 'required|numeric|min:0',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'organizador' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        
        // Manejar imagen
        if ($request->hasFile('imagen')) {
            $imagePath = $request->file('imagen')->store('fundraisings', 'public');
            $data['imagen'] = $imagePath;
        }

        Fundraising::create($data);

        return redirect()->route('fundraisings.index')
            ->with('success', 'Recaudación creada exitosamente.');
    }

    // Mostrar detalles
    public function show(Fundraising $fundraising)
    {
        return view('fundraisings.show', compact('fundraising'));
    }

    // Mostrar formulario de edición
    public function edit(Fundraising $fundraising)
    {
        return view('fundraisings.edit', compact('fundraising'));
    }

    // Actualizar recaudación
    public function update(Request $request, Fundraising $fundraising)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'meta' => 'required|numeric|min:0',
            'recaudado' => 'required|numeric|min:0',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'estado' => 'required|in:activo,completado,cancelado',
            'organizador' => 'required|string|max:255',
            'categoria' => 'required|string|max:255',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        
        // Manejar imagen
        if ($request->hasFile('imagen')) {
            $imagePath = $request->file('imagen')->store('fundraisings', 'public');
            $data['imagen'] = $imagePath;
        }

        $fundraising->update($data);

        return redirect()->route('fundraisings.index')
            ->with('success', 'Recaudación actualizada exitosamente.');
    }

    // Eliminar recaudación
    public function destroy(Fundraising $fundraising)
    {
        $fundraising->delete();
        
        return redirect()->route('fundraisings.index')
            ->with('success', 'Recaudación eliminada exitosamente.');
    }

    // Añadir donación
    public function addDonation(Request $request, $id)
    {
        $request->validate([
            'monto' => 'required|numeric|min:0.01'
        ]);

        $fundraising = Fundraising::findOrFail($id);
        $fundraising->recaudado += $request->monto;
        
        // Verificar si se alcanzó la meta
        if ($fundraising->recaudado >= $fundraising->meta) {
            $fundraising->estado = 'completado';
        }
        
        $fundraising->save();

        return redirect()->route('fundraisings.show', $fundraising->id)
            ->with('success', 'Donación añadida exitosamente.');
    }
}