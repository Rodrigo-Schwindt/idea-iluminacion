<?php

namespace App\Http\Controllers;

use App\Models\Space;
use App\Models\Product;
use Illuminate\Http\Request;

class SpaceController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'inspiration_id' => 'required|exists:inspirations,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|string|max:3', 
        ]);

        if ($request->filled('id')) {
            $space = Space::findOrFail($request->id);
            $space->update($data);
        } else {
            $space = Space::create($data);
        }

        if ($request->has('products')) {
            $space->products()->sync($request->products);
        } else {
            $space->products()->sync([]);
        }

        return redirect()->back()->with('success', 'Espacio guardado exitosamente');
    }

    public function destroy($id)
    {
        $space = Space::findOrFail($id);
        $space->products()->detach(); 
        $space->delete();

        return redirect()->back()->with('success', 'Espacio eliminado');
    }
}