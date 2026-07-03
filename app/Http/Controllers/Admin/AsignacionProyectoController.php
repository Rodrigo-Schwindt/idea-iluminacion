<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Content;
use Illuminate\Http\Request;

class AsignacionProyectoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $banner = Content::where('section_id', 44)->first() ?? new Content();
        $proyectos = Content::where('section_id', 90)
            ->with('clientes')
            ->orderByRaw('CASE WHEN `order` IS NULL THEN 1 ELSE 0 END')
            ->orderBy('order', 'DESC')
            ->get();

        return view('admin.asignacion-proyectos.index', compact('banner', 'proyectos'));
    }

    public function edit($id)
    {
        $proyecto = Content::where('section_id', 90)->findOrFail($id);
        $clientes = Cliente::where('status', 1)->orderBy('nombre', 'ASC')->get();
        $clientesAsignados = $proyecto->clientes()->pluck('clientes.id')->toArray();

        return view('admin.asignacion-proyectos.edit', compact('proyecto', 'clientes', 'clientesAsignados'));
    }

    public function update(Request $request, $id)
    {
        $proyecto = Content::where('section_id', 90)->findOrFail($id);
        
        $request->validate([
            'clientes' => 'nullable|array',
            'clientes.*' => 'exists:clientes,id'
        ]);

        // Sincronizar clientes (elimina los que no están, agrega los nuevos)
        $proyecto->clientes()->sync($request->clientes ?? []);

        return redirect()
            ->route('admin.asignacion-proyectos.index')
            ->with('success', 'Clientes asignados correctamente al proyecto');
    }
}