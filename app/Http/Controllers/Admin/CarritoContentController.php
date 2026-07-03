<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarritoContent;
use App\Models\Entrega;
use App\Models\FormaPago;
use Illuminate\Http\Request;

class CarritoContentController extends Controller
{
    public function index()
    {
        $carritoContent = CarritoContent::with(['entregas', 'formasPago'])->first();

        if (!$carritoContent) {
            $carritoContent = new CarritoContent();
        }

        return view('admin.carrito-content.index', compact('carritoContent'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'nullable|string',
            'description2' => 'nullable|string',
        ]);

        $carritoContent = CarritoContent::first();

        if ($carritoContent) {
            $carritoContent->update([
                'description' => $request->description,
                'description2' => $request->description2,
            ]);
        } else {
            $carritoContent = CarritoContent::create([
                'description' => $request->description,
                'description2' => $request->description2,
            ]);
        }

        return redirect()->route('carrito-content.index')
            ->with('success', 'Contenido del carrito actualizado correctamente');
    }

    public function storeEntrega(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'costo' => 'required|numeric',
            'orden' => 'nullable|integer',
            'visible' => 'nullable|boolean',
        ]);

        $carritoContent = CarritoContent::firstOrCreate([]);

        $carritoContent->entregas()->create([
            'title' => $request->title,
            'costo' => $request->costo,
            'orden' => $request->orden ?? 0,
            'visible' => $request->visible ?? true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Forma de entrega agregada correctamente'
        ]);
    }

    public function updateEntrega(Request $request, Entrega $entrega)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'costo' => 'required|numeric',
            'orden' => 'nullable|integer',
            'visible' => 'nullable|boolean',
        ]);

        $entrega->update([
            'title' => $request->title,
            'costo' => $request->costo,
            'orden' => $request->orden ?? 0,
            'visible' => $request->visible ?? true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Forma de entrega actualizada correctamente'
        ]);
    }

    public function deleteEntrega(Entrega $entrega)
    {
        $entrega->delete();

        return response()->json([
            'success' => true,
            'message' => 'Forma de entrega eliminada correctamente'
        ]);
    }

    public function storeFormaPago(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'desc' => 'nullable|string',
            'valor' => 'nullable|numeric',
            'orden' => 'nullable|integer',
            'visible' => 'nullable|boolean',
        ]);

        $carritoContent = CarritoContent::firstOrCreate([]);

        $carritoContent->formasPago()->create([
            'title' => $request->title,
            'desc' => $request->desc,
            'valor' => $request->valor,
            'orden' => $request->orden ?? 0,
            'visible' => $request->visible ?? true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Forma de pago agregada correctamente'
        ]);
    }

    public function updateFormaPago(Request $request, FormaPago $formaPago)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'desc' => 'nullable|string',
            'valor' => 'nullable|numeric',
            'orden' => 'nullable|integer',
            'visible' => 'nullable|boolean',
        ]);

        $formaPago->update([
            'title' => $request->title,
            'desc' => $request->desc,
            'valor' => $request->valor,
            'orden' => $request->orden ?? 0,
            'visible' => $request->visible ?? true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Forma de pago actualizada correctamente'
        ]);
    }

    public function deleteFormaPago(FormaPago $formaPago)
    {
        $formaPago->delete();

        return response()->json([
            'success' => true,
            'message' => 'Forma de pago eliminada correctamente'
        ]);
    }
}
